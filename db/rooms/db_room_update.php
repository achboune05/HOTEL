<?php

$room_id= $_POST['room_id'];
$room_number= $_POST['room_number']; 
$type= $_POST['type'];
$price_per_night= $_POST['price_per_night'];

$sql = "UPDATE 010_rooms SET room_number='$room_number',type='$type', price_per_night='$price_per_night'
        WHERE room_id='$room_id'";

if(mysqli_query($conn,$sql)){
    echo 'Numero de Habitacion '. $room_id . ' actualizada con exito';
}else{
    echo 'Error '. mysqli_error($conn);
}


?>