<?php

$room_number= $_POST['numero'];

$sql = "DELETE FROM 010_rooms WHERE room_id=$room_number";


if(mysqli_query($conn,$sql)){
    echo 'Habitación: '.$room_number.' eliminado con exito';

}else{
    echo 'Error'. mysqli_error($conn);
}


?>