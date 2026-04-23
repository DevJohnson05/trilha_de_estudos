<?php

    $data = new DateTime();
    /*$hoje = date('Y');
    $nascimento = "2005";*/

    $hoje_array = [
        'dia' => '21',//date('d'),
        'mes' => '09',//date('m'),
        'ano' => date('Y')
    ];

    $nascimento_array = [
        'dia' => '21',
        'mes' => '07',
        'ano' => '2005'
    ];

    $valor_da_sub = ($hoje_array['dia'] - $nascimento_array['dia'])." / ".($hoje_array['mes'] - $nascimento_array['mes'])." / ".($hoje_array['ano'] - $nascimento_array['ano']);


    var_dump($valor_da_sub);
?>