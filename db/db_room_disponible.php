<?php

    $date_in = $_GET['date_in'];
    $date_out = $_GET['date_out'];

    if($date_out<=$date_in){
        echo 'La fecha de salida debe ser posterior a la de entrada';
    }else{
    echo 'Reservado del '. $date_in . ' al '. $date_out;
    }





?>