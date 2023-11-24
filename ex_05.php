<?php
function rotone($str)
{
    $str = strtolower($str);
    $strlen = strlen($str);
    $ascii = 0;
    for ($i = 0; $i <= $strlen ; $i++){
     $ascii = ord($str[$i]) + 1;
     $str[$i]= chr($ascii);
    }
    echo $str . PHP_EOL;
}

rotone("skdvjksSSS");
