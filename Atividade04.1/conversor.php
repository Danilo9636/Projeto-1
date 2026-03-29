<?php

function conversor($c){
    $f = $c *9/5 + 32;
    return $f;
}

$conversor = conversor($_POST["celsius"]);

function exibir($conversor){
echo"A temperatura convertida para Fahrenheit é: ".$conversor;
}

exibir($conversor);

echo "A temperatura convertida para Fahrenheit é: ".$conversor;

?>