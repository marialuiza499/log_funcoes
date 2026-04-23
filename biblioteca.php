<?php

//Funções em php

namespace matematica;



echo "Na aula do dia 23/04/2026 eu aprendi a mexer no GitHub/Git e desenvolver funções no PHP! :)";
function Somar ($a,$b,$c){
    return$a+$b+$c;
}
echo "resultado: ", Somar (5,7,3);
function Subtrair($a,$b){
    return $a-$b;
}
echo "resultado: ", Subtrair(10, 5);
function Dividir($a,$b){
    return $a/$b;
}
echo "resultado: ", Dividir(10, 5);
echo "resultado: ", Subtrair(10, 5);
function Multiplicar($a,$b){
    return $a*$b;
}
echo "resultado: ", Multiplicar (10, 5);
namespace texto{
    function Concatenar ($nome,$sobrenome){
return $nome . " " . $sobrenome;
    }
}
namespace logica {
    function verificaIdade($idade){
     if ($idade>=18){
        return "Maior de idade";
     }   
     else{
        return "Menor de idade";
     }
    }
    function verificaExercito ($sexo, $idade){
        if ($idade >= 18 && $sexo == "Masculino"){
            return "Você está apto a servir ao exercito";
        }
        else{
            return "Você não cumpre aos requisitos";
        }
    }
}





?>