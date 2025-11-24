<?php

function leggiDaFile($percorso_file): array{
    $contenuto_json_file=file_get_contents($percorso_file);
    $json_convertito=json_decode($contenuto_json_file,true);
    if(!is_array($json_convertito)) $json_convertito=[];
    return $json_convertito;
}

function scriviSuFile($percorso_file,$payload): bool{
    $payload_json=json_encode($payload,JSON_PRETTY_PRINT);
    return file_put_contents($percorso_file,$payload_json);
}