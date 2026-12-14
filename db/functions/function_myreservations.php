<?php 
function myReservations($conn, $customer_id){

$sql= "SELECT r.date_in, r.date_out, o.room_number, o.type, o.price_per_night 
       FROM 010_reservations r
       INNER JOIN 010_rooms o ON r.room_id= o.room_id
       WHERE r.customer_id = $customer_id
       ORDER BY r.reservation_id DESC";

$myreservations = mysqli_query($conn,$sql);

return mysqli_fetch_all($myreservations, MYSQLI_ASSOC);


}




?>