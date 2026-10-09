


<h2>Habitaciones</h2>

<?php include 'db/db_room_select.php';   ?>


<?php 
    foreach($rooms as $room){
        echo $room['room_id'].' - '.$room['room_number'].' - '.$room['type'].' - '.$room['price_per_night'].' €<br>';
    }
?>