<?php

require_once "biblioteca.php";

use function matematica\Somar;
echo "Soma: ", Somar(1,1,1), "\n";
use function texto\Concatenar;
echo "Nome Completo: ", Concatenar ("João", "Silva");
echo "Status: ", verificaIdade (19);
echo "Status: ", verificaExercito ("Masculino");

?>