<?php

$room_id= $_POST['numero'];
$type= $_POST['tipo'];
$price= $_POST['precio'];

$sql = "UPDATE 010_rooms SET type='$type', price_per_night='$price'
        WHERE 010_room_id='$room_id'";

if(mysqli_query($conn,$sql)){
    echo 'Numero de Habitacion '. $room_id . ' actualizada con exito';
}else{
    echo 'Error '. mysqli_error($conn);
}


?>