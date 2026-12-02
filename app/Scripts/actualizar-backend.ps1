# Instala o actualiza el backend (appdatamachine) que corre bajo PM2 sin dañarlo.
# Lo lanza Cactualizar::actualizarBackend (PHP) en segundo plano; el avance queda en -ArchivoEstado.
# Nota: este archivo no tiene BOM, así que Windows PowerShell 5.1 lo lee como ANSI: los textos de
# Set-Estado van sin tildes.
#
# Actualización (ya existe main.js en -Destino), pensada para minimizar el tiempo caído y poder volver atrás:
#   1. Clona la versión nueva en una carpeta temporal (la app sigue corriendo).
#   2. Si cambiaron las dependencias, hace `npm ci` AQUÍ, en la carpeta temporal (la app sigue corriendo).
#   3. Copia de seguridad de la carpeta actual.
#   4. pm2 stop -> copia la versión nueva conservando .env y logs -> pm2 start.
#   5. Verifica que quede online; si no, restaura la copia de seguridad y reinicia la versión anterior.
#
# Instalación (no existe main.js en -Destino): igual, sin copia de seguridad. El .env ya lo escribió PHP con
# las IP del formulario. Si PM2 no está instalado, lo instala con npm. Abre en el firewall los puertos del .env.
param(
    [Parameter(Mandatory = $true)][string]$RepoUrl,
    [Parameter(Mandatory = $true)][string]$Destino,
    [Parameter(Mandatory = $true)][string]$NombrePm2,
    [Parameter(Mandatory = $true)][string]$Trabajo,
    [Parameter(Mandatory = $true)][string]$ArchivoEstado
)

$ErrorActionPreference = 'Continue'
$inicio = (Get-Date).ToString('s')
$sinBom = New-Object System.Text.UTF8Encoding($false)

function Set-Estado([string]$estado, [string]$paso, [string]$mensaje, [string]$version = '') {
    $obj = [ordered]@{ estado = $estado; paso = $paso; mensaje = $mensaje; version = $version; inicio = $inicio; actualizado = (Get-Date).ToString('s') }
    [IO.File]::WriteAllText($ArchivoEstado, ($obj | ConvertTo-Json), $sinBom)
}

function Invoke-Nativo([string]$exe, [string[]]$argumentos, [string]$cwd = $null) {
    if ($cwd) { Push-Location $cwd }
    try {
        $salida = & $exe @argumentos 2>&1 | Out-String
        $codigo = $LASTEXITCODE
    } finally {
        if ($cwd) { Pop-Location }
    }
    if ($codigo -ne 0) { throw "$exe $($argumentos -join ' ') fallo (codigo $codigo): $salida" }
    return $salida
}

function Leer-Version([string]$carpeta) {
    try { return (Get-Content (Join-Path $carpeta 'package.json') -Raw | ConvertFrom-Json).version } catch { return '' }
}

function Hash-Archivo([string]$ruta) {
    if (Test-Path $ruta) { return (Get-FileHash $ruta -Algorithm SHA256).Hash }
    return ''
}

function Copiar-Carpeta([string]$origen, [string]$destino, [string[]]$excluirDirs, [string[]]$excluirArchivos) {
    # /MIR deja el destino igual al origen (borra archivos viejos); lo excluido (/XD /XF) ni se copia ni se borra.
    $args = @($origen, $destino, '/MIR', '/NFL', '/NDL', '/NJH', '/NJS', '/NP', '/R:2', '/W:2')
    if ($excluirDirs.Count -gt 0) { $args += '/XD'; $args += $excluirDirs }
    if ($excluirArchivos.Count -gt 0) { $args += '/XF'; $args += $excluirArchivos }
    & robocopy @args | Out-Null
    if ($LASTEXITCODE -ge 8) { throw "robocopy fallo (codigo $LASTEXITCODE) copiando $origen -> $destino" }
}

# Ruta de pm2.cmd; si no está instalado lo instala globalmente con npm.
# Con Apache como servicio, el prefijo global de npm del usuario del servicio no suele estar en el PATH,
# por eso se busca también en `npm prefix -g`.
function Resolver-Pm2 {
    $cmd = Get-Command 'pm2.cmd' -ErrorAction SilentlyContinue
    if ($cmd) { return $cmd.Source }
    $prefijo = (& npm.cmd prefix -g 2>$null | Out-String).Trim()
    $ruta = if ($prefijo) { Join-Path $prefijo 'pm2.cmd' } else { '' }
    if ($ruta -and (Test-Path $ruta)) { return $ruta }
    Set-Estado 'en_proceso' 'pm2' 'PM2 no esta instalado; instalandolo (puede tardar unos minutos)...'
    Invoke-Nativo 'npm.cmd' @('install', '-g', 'pm2', '--no-audit', '--no-fund') | Out-Null
    $cmd = Get-Command 'pm2.cmd' -ErrorAction SilentlyContinue
    if ($cmd) { return $cmd.Source }
    $prefijo = (& npm.cmd prefix -g 2>$null | Out-String).Trim()
    $ruta = Join-Path $prefijo 'pm2.cmd'
    if (Test-Path $ruta) { return $ruta }
    throw 'Se instalo PM2 con npm pero no se encontro pm2.cmd.'
}

# Proceso de PM2 con nombre $NombrePm2, o $null si no está registrado.
function Get-AppPm2 {
    try {
        $lista = (& $script:Pm2 jlist 2>$null | Out-String)
        $i = $lista.IndexOf('[')
        if ($i -lt 0) { return $null }
        return ($lista.Substring($i) | ConvertFrom-Json) | Where-Object { $_.name -eq $NombrePm2 } | Select-Object -First 1
    } catch { return $null }
}

function Esperar-Online([int]$segundos) {
    # El primer arranque puede tardar ~20 s (antivirus); se exige que siga online tras una segunda lectura.
    $limite = (Get-Date).AddSeconds($segundos)
    while ((Get-Date) -lt $limite) {
        Start-Sleep -Seconds 4
        $app = Get-AppPm2
        if ($app -and $app.pm2_env.status -eq 'online') {
            Start-Sleep -Seconds 6
            $app2 = Get-AppPm2
            if ($app2 -and $app2.pm2_env.status -eq 'online' -and $app2.pm2_env.restart_time -eq $app.pm2_env.restart_time) { return $true }
        }
    }
    return $false
}

# Registra de nuevo la app en PM2 (ecosystem.config.js puede haber cambiado) y guarda la lista.
function Iniciar-Pm2 {
    if (Get-AppPm2) { & $script:Pm2 delete $NombrePm2 2>&1 | Out-Null }
    New-Item -ItemType Directory -Force -Path (Join-Path $Destino 'logs') | Out-Null
    Invoke-Nativo $script:Pm2 @('start', (Join-Path $Destino 'ecosystem.config.js')) | Out-Null
    Invoke-Nativo $script:Pm2 @('save') | Out-Null
}

# Mejor esfuerzo: abre en el firewall el puerto HTTP y los de los luxómetros que diga el .env.
function Abrir-Firewall {
    try {
        $envFile = Join-Path $Destino '.env'
        if (-not (Test-Path $envFile)) { return }
        $puertos = @()
        foreach ($linea in (Get-Content $envFile)) {
            if ($linea -match '^\s*(PORT|PUERTOLUXOMETROMIXTA|PUERTOLUXOMETROMOTOS)\s*=\s*["'']?(\d+)') { $puertos += $Matches[2] }
        }
        $puertos = $puertos | Select-Object -Unique
        if ($puertos.Count -eq 0) { return }
        $nombre = 'appdatamachine-AppData'
        $lista = $puertos -join ','
        & netsh advfirewall firewall delete rule "name=$nombre" 2>&1 | Out-Null
        & netsh advfirewall firewall add rule "name=$nombre" dir=in action=allow protocol=TCP "localport=$lista" 2>&1 | Out-Null
    } catch { }
}

# Apache como servicio arranca con el PATH que había al iniciar Windows (o el del usuario del servicio), que
# puede no incluir Node.js ni Git si se instalaron después. Se reconstruye desde el registro (Máquina + Usuario)
# y se agregan las carpetas de instalación habituales.
function Preparar-Path {
    $partes = @()
    foreach ($ambito in 'Machine', 'User') {
        $p = [Environment]::GetEnvironmentVariable('Path', $ambito)
        if ($p) { $partes += $p.Split(';') }
    }
    $partes += $env:Path.Split(';')
    $comunes = @()
    foreach ($base in @($env:ProgramFiles, ${env:ProgramFiles(x86)}, $env:ProgramW6432)) {
        if ($base) { $comunes += (Join-Path $base 'nodejs'); $comunes += (Join-Path $base 'Git\cmd') }
    }
    if ($env:ProgramData) { $comunes += (Join-Path $env:ProgramData 'npm') }
    if ($env:APPDATA) { $comunes += (Join-Path $env:APPDATA 'npm') }
    if ($env:NVM_SYMLINK) { $comunes += $env:NVM_SYMLINK }
    foreach ($c in $comunes) { if ($c -and (Test-Path $c)) { $partes += $c } }
    $env:Path = (($partes | ForEach-Object { $_.Trim() } | Where-Object { $_ }) | Select-Object -Unique) -join ';'

    if (-not (Get-Command 'node.exe' -ErrorAction SilentlyContinue) -or -not (Get-Command 'npm.cmd' -ErrorAction SilentlyContinue)) {
        throw 'No se encontro Node.js (node.exe / npm.cmd) en este PC. Instale Node.js LTS con el instalador oficial y vuelva a intentar.'
    }
    if (-not (Get-Command 'git.exe' -ErrorAction SilentlyContinue)) {
        throw 'No se encontro Git (git.exe) en este PC. Instale Git for Windows y vuelva a intentar.'
    }
}

$staging = Join-Path $Trabajo 'staging'
$respaldo = Join-Path $Trabajo 'respaldo'
$detuvo = $false
$copio = $false
$instalacion = -not (Test-Path (Join-Path $Destino 'main.js'))
$versionAnterior = Leer-Version $Destino
$script:Pm2 = $null

try {
    Preparar-Path
    New-Item -ItemType Directory -Force -Path $Trabajo | Out-Null
    if ($instalacion -and (Test-Path $respaldo)) { Remove-Item $respaldo -Recurse -Force }

    # 1. Clonar la version nueva
    Set-Estado 'en_proceso' 'descargando' 'Descargando la nueva version del backend...'
    if (Test-Path $staging) { Remove-Item $staging -Recurse -Force }
    $intento = 1
    while ($true) {
        try { Invoke-Nativo 'git' @('clone', '--depth', '1', $RepoUrl, $staging) | Out-Null; break }
        catch { if ($intento -ge 3) { throw }; $intento++; Start-Sleep -Seconds 3; if (Test-Path $staging) { Remove-Item $staging -Recurse -Force } }
    }
    if (-not (Test-Path (Join-Path $staging 'main.js'))) { throw 'El repositorio descargado no contiene main.js; no parece un paquete release.' }
    $versionNueva = Leer-Version $staging

    # 2. Dependencias: solo si cambiaron, y se instalan en staging mientras la app sigue corriendo
    $cambioDeps = ((Hash-Archivo (Join-Path $staging 'package-lock.json')) -ne (Hash-Archivo (Join-Path $Destino 'package-lock.json'))) -or
                  ((Hash-Archivo (Join-Path $staging 'package.json')) -ne (Hash-Archivo (Join-Path $Destino 'package.json'))) -or
                  (-not (Test-Path (Join-Path $Destino 'node_modules')))
    if ($cambioDeps) {
        Set-Estado 'en_proceso' 'dependencias' 'Instalando dependencias (puede tardar unos minutos)...' $versionNueva
        Invoke-Nativo 'npm.cmd' @('ci', '--omit=dev', '--no-audit', '--no-fund') $staging | Out-Null
    }

    # PM2 (lo instala si falta)
    $script:Pm2 = Resolver-Pm2

    # 3. Copia de seguridad (con node_modules solo si van a cambiar)
    if (-not $instalacion) {
        Set-Estado 'en_proceso' 'respaldo' 'Creando copia de seguridad de la version actual...' $versionNueva
        if (Test-Path $respaldo) { Remove-Item $respaldo -Recurse -Force }
        $excRespaldo = @('logs'); if (-not $cambioDeps) { $excRespaldo += 'node_modules' }
        Copiar-Carpeta $Destino $respaldo $excRespaldo @()
    }

    # 4. Cambio de version con la app detenida
    Set-Estado 'en_proceso' 'reemplazando' $(if ($instalacion) { 'Copiando archivos del backend...' } else { 'Deteniendo el servicio y reemplazando archivos...' }) $versionNueva
    if (Get-AppPm2) { Invoke-Nativo $script:Pm2 @('stop', $NombrePm2) | Out-Null }
    $detuvo = $true
    $excNuevo = @('.git', 'logs'); if (-not $cambioDeps) { $excNuevo += 'node_modules' }
    $copio = $true
    Copiar-Carpeta $staging $Destino $excNuevo @('.env')
    if (-not (Test-Path (Join-Path $Destino '.env'))) { throw "No existe $Destino\.env con la configuracion del backend." }

    # 5. Reiniciar y verificar
    Set-Estado 'en_proceso' 'reiniciando' 'Iniciando el servicio y verificando...' $versionNueva
    Abrir-Firewall
    Iniciar-Pm2
    if (-not (Esperar-Online 60)) { throw "El servicio $NombrePm2 no quedo online. Revise las IP del formulario y $Destino\logs\err.log." }

    if ($instalacion) {
        Set-Estado 'ok' 'terminado' "Backend $versionNueva instalado y en linea." $versionNueva
    } else {
        Set-Estado 'ok' 'terminado' "Backend actualizado de $versionAnterior a $versionNueva." $versionNueva
    }
} catch {
    $motivo = $_.Exception.Message
    if ($instalacion -and $copio) {
        # No hay version anterior a la cual volver: se deja detenido para que no quede reiniciandose.
        if ($script:Pm2 -and (Get-AppPm2)) { & $script:Pm2 delete $NombrePm2 2>&1 | Out-Null; & $script:Pm2 save 2>&1 | Out-Null }
        Set-Estado 'error' 'instalacion_fallida' "Fallo la instalacion: $motivo" ''
    } elseif ($copio -or $detuvo) {
        # Volver a la version anterior
        try {
            Set-Estado 'en_proceso' 'restaurando' "Fallo la actualizacion ($motivo). Restaurando la version anterior..." $versionAnterior
            if (Get-AppPm2) { & $script:Pm2 stop $NombrePm2 2>&1 | Out-Null }
            if (Test-Path $respaldo) {
                $excRest = @('logs'); if (-not (Test-Path (Join-Path $respaldo 'node_modules'))) { $excRest += 'node_modules' }
                Copiar-Carpeta $respaldo $Destino $excRest @('.env')
            }
            Iniciar-Pm2
            $ok = Esperar-Online 60
            $detalle = if ($ok) { 'Se restauro la version anterior y el servicio esta online.' } else { 'NO se pudo dejar el servicio online; revise pm2 logs.' }
            Set-Estado 'error' 'restaurado' "Fallo la actualizacion: $motivo. $detalle" $versionAnterior
        } catch {
            Set-Estado 'error' 'restauracion_fallida' "Fallo la actualizacion: $motivo. Ademas fallo la restauracion: $($_.Exception.Message). Copia de seguridad en $respaldo" $versionAnterior
        }
    } else {
        Set-Estado 'error' 'sin_cambios' "No se modifico nada: $motivo" $versionAnterior
    }
} finally {
    if (Test-Path $staging) { Remove-Item $staging -Recurse -Force -ErrorAction SilentlyContinue }
}
