<?php

function versionAplicaction(){
    //1 escritorio
    //0 android
    return 0;
}
// Sistema SICOV de la sede ('INDRA' o 'CI2'). Sale del valor 'sicov' de la configuracion de la oficina
// (storage/app/system/oficina.json, descargada con las lineas; cifrada igual que lineas.json), asi el
// despliegue no depende de un valor fijo en el codigo. Si falta el archivo o el valor es invalido: 'CI2' (el mas comun).
function sicov(){
    static $valor = null;
    if ($valor !== null) {
        return $valor;
    }
    $valor = 'CI2';
    $ruta = storage_path('app/system/oficina.json');
    if (is_file($ruta)) {
        $datos = json_decode((string) (new \App\Libraries\Encrypt())->decrypt((string) file_get_contents($ruta)), true);
        if (is_array($datos)) {
            foreach ($datos as $d) {
                if (is_array($d) && ($d['nombre'] ?? '') === 'sicov') {
                    $nombre = strtoupper(trim((string) ($d['valor'] ?? '')));
                    if (in_array($nombre, ['INDRA', 'CI2'], true)) {
                        $valor = $nombre;
                    }
                    break;
                }
            }
        }
    }
    return $valor;
}

function versionapp(){
    return '1';
}