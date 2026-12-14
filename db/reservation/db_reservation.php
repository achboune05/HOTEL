<?php

$customer_id = $_SESSION['customer_id'];


$sql = "SELECT re.reservation_id,re.date_in,re.date_out,c.name,c.email,c.phone,c.city,c.dni,r.room_number
 FROM  010_reservations re 
 INNER JOIN 010_rooms r ON re.room_id = r.room_id
 INNER JOIN 010_customer c ON re.customer_id= c.customer_id";

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo 'error';
}

$reservations = mysqli_fetch_all($result, MYSQLI_ASSOC);

?>