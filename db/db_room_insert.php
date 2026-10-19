<?php

$hotel_id= $_POST['hotel_id'];
$room_number= $_POST['room_number'];
$type= $_POST['type'];
$price= $_POST['price_per_night'];


$sql = "INSERT INTO 010_rooms(hotel_id,room_number,type,price_per_night)
        VALUES('$hotel_id', '$room_number', '$type', '$price')";

if(mysqli_query($conn,$sql)){
    echo 'Habitacion '. $room_number . ' insertada con exito en el hotel '. $hotel_id;
}else{
    echo 'Error'. mysqli_error($conn);
}



?>


