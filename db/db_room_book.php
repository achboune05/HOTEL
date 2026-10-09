
<?php

$date_in= $_POST['date_in'];
$date_out= $_POST['date_out'];
$room_id= $_POST['room_id'];
$customer= $_POST['customer'];

$sql = "SELECT * FROM reservation WHERE room_id='$room_id' AND date_in <'$date_out' AND date_out>'$date_in'";



?>