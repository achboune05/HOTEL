<?php

    $date_in = $_GET['date_in'];
    $date_out = $_GET['date_out'];

    if($date_out<=$date_in){
        echo 'La fecha de salida debe ser posterior a la de entrada';
    }else{
        
    echo 'Reservas disponibles del '. $date_in . ' al '. $date_out;
    }

    $sql= "SELECT * FROM 010_rooms WHERE room_id NOT IN(SELECT room_id FROM 010_reservations WHERE date_in<'$date_out' AND date_out>'$date_in')";

    $result= mysqli_query($conn,$sql);
    $libres= mysqli_fetch_all($result,MYSQLI_ASSOC);

    mysqli_free_result($result);





?>