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

# Agrega una carpeta al PATH de la máquina (para que `pm2` funcione en cualquier consola nueva). Mejor esfuerzo.
function Agregar-PathMaquina([string]$carpeta) {
    try {
        $actual = [Environment]::GetEnvironmentVariable('Path', 'Machine')
        $partes = @($actual -split ';' | Where-Object { $_ } | ForEach-Object { $_.TrimEnd('\') })
        if ($partes -notcontains $carpeta.TrimEnd('\')) {
            [Environment]::SetEnvironmentVariable('Path', ($actual.TrimEnd(';') + ';' + $carpeta), 'Machine')
        }
    } catch { }
}

# Ruta de pm2.cmd. Si el PC ya tiene PM2 se usa ese: un segundo PM2 de otra versión no coincide con el daemon que
# está corriendo. Orden:
#   1. C:\ProgramData\npm\npm (carpeta de pm2-installer, el PM2 como servicio de Windows).
#   2. El que esté en el PATH.
#   3. El npm global de esta cuenta.
#   4. C:\ProgramData\npm (el que instala este script). Va al final: en un PC con PM2 manual puede haber quedado
#      uno de más de una actualización anterior.
# Solo si no hay ninguno se instala en C:\ProgramData\npm, que la ven todas las cuentas; se agrega al PATH de la
# máquina y se fija PM2_HOME de la máquina, para que `pm2 status` en una consola de administrador muestre este PM2.
function Resolver-Pm2 {
    $global = if ($env:ProgramData) { Join-Path $env:ProgramData 'npm' } else { $null }
    $propio = if ($global) { Join-Path $global 'pm2.cmd' } else { $null }

    $candidatos = @()
    if ($global) { $candidatos += (Join-Path $global 'npm\pm2.cmd') }
    $candidatos += @(Get-Command 'pm2.cmd' -All -ErrorAction SilentlyContinue | ForEach-Object { $_.Source })
    $prefijo = (& npm.cmd prefix -g 2>$null | Out-String).Trim()
    if ($prefijo) { $candidatos += (Join-Path $prefijo 'pm2.cmd') }
    foreach ($c in $candidatos) {
        if ($c -and $c -ne $propio -and (Test-Path $c)) { return $c }
    }

    if ($propio) {
        if (-not (Test-Path $propio)) {
            Set-Estado 'en_proceso' 'pm2' 'Instalando PM2 para todos los usuarios (puede tardar unos minutos)...'
            try { Invoke-Nativo 'npm.cmd' @('install', '-g', 'pm2', '--prefix', $global, '--no-audit', '--no-fund') | Out-Null } catch { }
        }
        if (Test-Path $propio) {
            Agregar-PathMaquina $global
            if ($env:Path -notlike "*$global*") { $env:Path = "$global;$env:Path" }
            try {
                if (-not [Environment]::GetEnvironmentVariable('PM2_HOME', 'Machine') -and $env:PM2_HOME -eq (Join-Path $env:ProgramData 'pm2')) {
                    [Environment]::SetEnvironmentVariable('PM2_HOME', $env:PM2_HOME, 'Machine')
                }
            } catch { }
            return $propio
        }
    }
    Set-Estado 'en_proceso' 'pm2' 'PM2 no esta instalado; instalandolo (puede tardar unos minutos)...'
    Invoke-Nativo 'npm.cmd' @('install', '-g', 'pm2', '--no-audit', '--no-fund') | Out-Null
    $cmd = Get-Command 'pm2.cmd' -ErrorAction SilentlyContinue
    if ($cmd) { return $cmd.Source }
    $prefijo = (& npm.cmd prefix -g 2>$null | Out-String).Trim()
    if (Test-Path (Join-Path $prefijo 'pm2.cmd')) { return (Join-Path $prefijo 'pm2.cmd') }
    throw 'Se instalo PM2 con npm pero no se encontro pm2.cmd.'
}

# Proceso de PM2 con nombre $NombrePm2, o $null si no está registrado.
# `pm2 jlist` incluye el entorno de cada proceso, con claves que solo difieren en mayúsculas (username/USERNAME,
# Path/PATH): ConvertFrom-Json de Windows PowerShell 5.1 falla con eso. Se filtra con node y a PowerShell solo
# le llegan nombre, pid, estado y reinicios. (El JS usa solo comillas simples: PS 5.1 rompe las dobles al
# pasarlas a un programa externo.)
function Get-AppPm2 {
    try {
        $js = "let s='';process.stdin.on('data',d=>s+=d).on('end',()=>{const i=s.indexOf('[');const l=i<0?[]:JSON.parse(s.slice(i));const a=l.find(x=>x.name===process.argv[1]);console.log(a?JSON.stringify({name:a.name,pid:a.pid,pm2_env:{status:a.pm2_env.status,restart_time:a.pm2_env.restart_time}}):'null')})"
        $salida = (& $script:Pm2 jlist 2>$null | & node.exe -e $js $NombrePm2 2>$null | Out-String).Trim()
        if (-not $salida -or $salida -eq 'null') { return $null }
        return ($salida | ConvertFrom-Json)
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

    # pm2-installer guarda PM2_HOME (C:\ProgramData\pm2) a nivel de máquina. Si este proceso no la ve, pm2 abre
    # un daemon aparte en el perfil del usuario, no encuentra la app del servicio y esta sigue ocupando el puerto.
    $pm2Home = [Environment]::GetEnvironmentVariable('PM2_HOME', 'Machine')
    if (-not $pm2Home) { $pm2Home = [Environment]::GetEnvironmentVariable('PM2_HOME', 'User') }
    if (-not $pm2Home -and $env:ProgramData -and (Test-Path (Join-Path $env:ProgramData 'pm2\dump.pm2'))) { $pm2Home = Join-Path $env:ProgramData 'pm2' }
    if ($pm2Home) { $env:PM2_HOME = $pm2Home }

    if (-not (Get-Command 'node.exe' -ErrorAction SilentlyContinue) -or -not (Get-Command 'npm.cmd' -ErrorAction SilentlyContinue)) {
        throw 'No se encontro Node.js (node.exe / npm.cmd) en este PC. Instale Node.js LTS con el instalador oficial y vuelva a intentar.'
    }
    if (-not (Get-Command 'git.exe' -ErrorAction SilentlyContinue)) {
        throw 'No se encontro Git (git.exe) en este PC. Instale Git for Windows y vuelva a intentar.'
    }
}

# Últimas líneas de logs\err.log y logs\out.log, para que el motivo real del fallo se vea en AppData.
function Ultimo-Error {
    $texto = ''
    foreach ($nombre in 'err.log', 'out.log') {
        try {
            $f = Join-Path $Destino "logs\$nombre"
            if (-not (Test-Path $f)) { continue }
            # El log es UTF-8 y puede traer colores de consola (secuencias ESC[..m).
            $lineas = Get-Content $f -Tail 6 -Encoding UTF8 | ForEach-Object { ($_ -replace "$([char]27)\[[0-9;]*m", '').Trim() } | Where-Object { $_ }
            if ($lineas) { $texto += " Ultimas lineas de ${nombre}: " + ($lineas -join ' | ') }
        } catch { }
    }
    return $texto
}

# Lo que ve PM2 de la app y quién tiene el puerto. Si lo tiene la propia app, no es un conflicto de puerto.
function Diagnostico-Pm2 {
    $app = Get-AppPm2
    $texto = if ($app) { " PM2: estado $($app.pm2_env.status), PID $($app.pid), reinicios $($app.pm2_env.restart_time)." }
             else { " PM2: no se pudo leer la app $NombrePm2." }
    $puerto = Puerto-Env
    if (-not $puerto) { return $texto }
    $procId = Pid-Puerto $puerto
    if (-not $procId) { return "$texto Nadie escucha en el puerto $puerto." }
    if ($app -and [int]$app.pid -eq $procId) { return "$texto El puerto $puerto lo tiene la propia app." }
    return "$texto$(Puerto-Ocupado)"
}

function Puerto-Env {
    try {
        $linea = Get-Content (Join-Path $Destino '.env') | Where-Object { $_ -match '^\s*PORT\s*=\s*["'']?(\d+)' } | Select-Object -First 1
        if ($linea -and ($linea -match '(\d+)')) { return [int]$Matches[1] }
    } catch { }
    return $null
}

# PID del proceso que escucha en el puerto, o $null. Get-NetTCPConnection no depende del idioma de Windows.
function Pid-Puerto([int]$puerto) {
    try {
        $con = Get-NetTCPConnection -State Listen -LocalPort $puerto -ErrorAction SilentlyContinue | Select-Object -First 1
        if ($con) { return [int]$con.OwningProcess }
        $uso = & netstat -ano -p tcp 2>$null | Select-String -Pattern ":$puerto\s+\S+:0\s+\S+\s+(\d+)" | Select-Object -First 1
        if ($uso) { return [int]$uso.Matches[0].Groups[1].Value }
    } catch { }
    return $null
}

# Si otro proceso ocupa el puerto del .env, devuelve el motivo (vacío si está libre).
function Puerto-Ocupado {
    $puerto = Puerto-Env
    if (-not $puerto) { return '' }
    $procId = Pid-Puerto $puerto
    if (-not $procId) { return '' }
    $nombre = (Get-Process -Id $procId -ErrorAction SilentlyContinue).ProcessName
    $detalle = ''
    try {
        $padreId = (Get-CimInstance Win32_Process -Filter "ProcessId=$procId").ParentProcessId
        $padre = Get-CimInstance Win32_Process -Filter "ProcessId=$padreId" -ErrorAction SilentlyContinue
        if ($padre) {
            $linea = [string]$padre.CommandLine
            if ($linea.Length -gt 160) { $linea = $linea.Substring(0, 160) + '...' }
            $detalle = " iniciado por $($padre.Name) (PID $padreId): $linea"
        }
    } catch { }
    return " El puerto $puerto esta ocupado por el proceso $nombre (PID $procId)$detalle."
}

# Carpetas de datos de PM2 (PM2_HOME) cuyo daemon está corriendo: @{ Home; Pid }.
function Daemons-Pm2 {
    $candidatos = @()
    if ($env:ProgramData) { $candidatos += (Join-Path $env:ProgramData 'pm2') }
    $usuarios = Join-Path $env:SystemDrive 'Users'
    Get-ChildItem $usuarios -Directory -Force -ErrorAction SilentlyContinue | ForEach-Object { $candidatos += (Join-Path $_.FullName '.pm2') }
    if ($env:SystemRoot) { $candidatos += (Join-Path $env:SystemRoot 'System32\config\systemprofile\.pm2') }
    if ($env:SystemDrive) { $candidatos += (Join-Path $env:SystemDrive 'etc\.pm2') }
    $vivos = @()
    foreach ($h in $candidatos) {
        try {
            $f = Join-Path $h 'pm2.pid'
            if (-not (Test-Path $f)) { continue }
            $p = [int]((Get-Content $f -Raw).Trim())
            if (Get-Process -Id $p -ErrorAction SilentlyContinue) { $vivos += [pscustomobject]@{ Home = $h; Pid = $p } }
        } catch { }
    }
    return $vivos
}

# Sin PM2_HOME en el entorno (PM2 instalado a mano por un usuario y Apache corriendo con otra cuenta), pm2
# usaría el perfil de la cuenta de Apache y no vería la app. Se busca el daemon que de verdad la maneja:
#   1. El padre del proceso que ocupa el PORT del .env es el daemon de PM2 que lo lanzó (su pm2.pid).
#   2. Si no, un daemon vivo cuyo dump.pm2 (pm2 save) contiene la app.
function Detectar-Pm2Home {
    if ($env:PM2_HOME) { return }
    Buscar-Pm2Home
    # Sin ninguno: carpeta fija (la misma de pm2-installer). Para la cuenta SYSTEM, sin HOMEPATH, pm2 usaría C:\etc\.pm2.
    if (-not $env:PM2_HOME -and $env:ProgramData) {
        $env:PM2_HOME = Join-Path $env:ProgramData 'pm2'
        New-Item -ItemType Directory -Force -Path $env:PM2_HOME | Out-Null
    }
}

function Buscar-Pm2Home {
    $vivos = Daemons-Pm2
    if (-not $vivos) { return }
    $puerto = Puerto-Env
    if ($puerto) {
        $procId = Pid-Puerto $puerto
        if ($procId) {
            try {
                $padreId = (Get-CimInstance Win32_Process -Filter "ProcessId=$procId").ParentProcessId
                $dueno = $vivos | Where-Object { $_.Pid -eq $padreId } | Select-Object -First 1
                if ($dueno) { $env:PM2_HOME = $dueno.Home; return }
            } catch { }
        }
    }
    foreach ($v in $vivos) {
        $dump = Join-Path $v.Home 'dump.pm2'
        if ((Test-Path $dump) -and ((Get-Content $dump -Raw) -match ('"name"\s*:\s*"' + [regex]::Escape($NombrePm2) + '"'))) {
            $env:PM2_HOME = $v.Home; return
        }
    }
}

# En Windows todos los PM2 comparten el canal \\.\pipe\rpc.sock, sin importar PM2_HOME. Si el backend lo lanzó
# el PM2 de otra cuenta de Windows (p. ej. el usuario que lo instaló a mano) y Apache corre como otra cuenta,
# los comandos pm2 de este script no lo controlan. Si el proceso que ocupa el PORT es hijo del daemon de PM2
# (lib\Daemon.js) y ese daemon solo tiene procesos node como hijos, se cierran daemon e hijos para que el
# backend lo administre el PM2 de AppData. Devuelve $true si lo hizo.
function Tomar-ControlPm2Ajeno {
    try {
        $puerto = Puerto-Env
        if (-not $puerto) { return $false }
        $procId = Pid-Puerto $puerto
        if (-not $procId) { return $false }
        # Si es la app de nuestro propio PM2, no es ajeno: no se cierra nada.
        $propia = Get-AppPm2
        if ($propia -and [int]$propia.pid -eq [int]$procId) { return $false }
        $app = Get-CimInstance Win32_Process -Filter "ProcessId=$procId"
        $daemon = Get-CimInstance Win32_Process -Filter "ProcessId=$($app.ParentProcessId)" -ErrorAction SilentlyContinue
        if (-not $daemon -or $daemon.CommandLine -notmatch 'pm2[\\/]+lib[\\/]+Daemon\.js') { return $false }
        # conhost.exe es la consola que Windows asocia al daemon; se cierra sola con él.
        $hijos = @(Get-CimInstance Win32_Process -Filter "ParentProcessId=$($daemon.ProcessId)" | Where-Object { $_.Name -ne 'conhost.exe' })
        if ($hijos | Where-Object { $_.Name -ne 'node.exe' }) { return $false }
        Stop-Process -Id $daemon.ProcessId -Force -ErrorAction SilentlyContinue
        foreach ($h in $hijos) { Stop-Process -Id $h.ProcessId -Force -ErrorAction SilentlyContinue }
        Start-Sleep -Seconds 2
        return $true
    } catch { return $false }
}

$staging = Join-Path $Trabajo 'staging'
$respaldo = Join-Path $Trabajo 'respaldo'
$detuvo = $false
$copio = $false
$instalacion = -not (Test-Path (Join-Path $Destino 'main.js'))
$versionAnterior = Leer-Version $Destino
$script:Pm2 = $null
$script:TomoControl = $false

try {
    Preparar-Path
    Detectar-Pm2Home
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
    $registrada = [bool](Get-AppPm2)
    if ($registrada) { Invoke-Nativo $script:Pm2 @('stop', $NombrePm2) | Out-Null }
    # Con la app detenida el puerto debe quedar libre; si sigue ocupado la version nueva no podria arrancar.
    $ocupado = ''
    for ($i = 0; $i -lt 5; $i++) { $ocupado = Puerto-Ocupado; if (-not $ocupado) { break }; Start-Sleep -Seconds 2 }
    if ($ocupado) {
        # Si lo ocupa una app del PM2 de otra cuenta de Windows (este proceso no puede controlarlo), se toma el control.
        if (Tomar-ControlPm2Ajeno) {
            $script:TomoControl = $true
            for ($i = 0; $i -lt 5; $i++) { $ocupado = Puerto-Ocupado; if (-not $ocupado) { break }; Start-Sleep -Seconds 2 }
        }
    }
    # Aun no se ha copiado nada: se vuelve a levantar lo que habia y se informa sin tocar archivos.
    if ($ocupado) {
        if ($registrada) { & $script:Pm2 restart $NombrePm2 2>&1 | Out-Null }
        throw "No se puede iniciar el backend:$ocupado No pertenece al PM2 de AppData ($env:PM2_HOME). Si se inicio a mano (node main.js o una consola), cierrelo y vuelva a intentar."
    }
    $detuvo = $true
    $excNuevo = @('.git', 'logs'); if (-not $cambioDeps) { $excNuevo += 'node_modules' }
    $copio = $true
    Copiar-Carpeta $staging $Destino $excNuevo @('.env')
    if (-not (Test-Path (Join-Path $Destino '.env'))) { throw "No existe $Destino\.env con la configuracion del backend." }

    # 5. Reiniciar y verificar
    Set-Estado 'en_proceso' 'reiniciando' 'Iniciando el servicio y verificando...' $versionNueva
    Abrir-Firewall
    Iniciar-Pm2
    if (-not (Esperar-Online 60)) { throw "El servicio $NombrePm2 no quedo online.$(Diagnostico-Pm2)$(Ultimo-Error)" }

    if ($instalacion) {
        Set-Estado 'ok' 'terminado' "Backend $versionNueva instalado y en linea." $versionNueva
    } else {
        $nota = if ($script:TomoControl) { ' El backend estaba en el PM2 de otra cuenta de Windows; desde ahora lo administra AppData.' } else { '' }
        Set-Estado 'ok' 'terminado' "Backend actualizado de $versionAnterior a $versionNueva.$nota" $versionNueva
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
            $detalle = if ($ok) { 'Se restauro la version anterior y el servicio esta online.' } else { "NO se pudo dejar el servicio online.$(Diagnostico-Pm2)" }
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
