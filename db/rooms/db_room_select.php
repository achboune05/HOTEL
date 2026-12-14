<?php

$sql = 'SELECT room_id,hotel_id,room_number,type, price_per_night FROM 010_rooms';

$result = mysqli_query($conn, $sql);

$rooms = mysqli_fetch_all($result, MYSQLI_ASSOC);

mysqli_free_result($result);

?>
