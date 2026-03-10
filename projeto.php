<?php
    $nome="Tio Chico";
    $salario=1000;
    echo "Boa noite,".$nome."<br>Seu salario é de:".$salario;

    echo"<br>"; 
    if($salario>900){
        echo "Bom salario";
    } else {
            echo "preciso de aumento";
    } 

    $salario = 800;
    while($salario<900){
        echo "<br>Valor do salario:".$salario;
        $salario = $salario+1;
    }

?>  