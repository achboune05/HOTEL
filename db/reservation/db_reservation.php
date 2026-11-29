<?php

$customer_id = $_SESSION['customer_id'];


$sql = "SELECT * FROM 010_reservations WHERE customer_id=$customer_id";
$reservations = mysqli_query($conn,$sql);

mysqli_fetch_all($reservations, MYSQLI_ASSOC);

?>