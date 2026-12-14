<?php
$room_id = $_GET['room_id'] ?? $_POST['room_id'];

$sql= "SELECT * FROM 010_rooms WHERE room_id = $room_id";
$result = mysqli_query($conn,$sql);
$room = mysqli_fetch_assoc($result);



?>