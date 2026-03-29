<?php

if(empty($_POST["nota1"]||$_POST["nota2"]||$_POST["nota3"])){
    echo "Lance todas as notas";
    echo "<br><a href=\"index.php\">Novo calculo de média</a>";
}

$nota1= $_POST["nota1"];
$nota2= $_POST["nota2"];
$nota3= $_POST["nota3"];

$media = ($nota1+$nota2+$nota3)/3;

if($media>=7){
    echo "<h1>Parabéns: ".$media."</h1>";
} else {
    echo "Reprovado";
}
?>
<br>
<a href="index.php">Novo calculo</a>;