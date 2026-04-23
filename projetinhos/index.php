<?php

    use classes\jogadas;
    use classes\Jogador;

    require_once "functions/dd.php";
    require_once "classes/jogadas.php";
    require_once "classes/Jogador.php";

    $a = ['a' =>1, 'b' => 1];
    $b = $a;

    dd($b);

?>