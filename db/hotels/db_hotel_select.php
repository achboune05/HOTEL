<?php 


$sql = "SELECT hotel_id,hotel_name,city,address,zip,country FROM 010_hotels ";

$result = mysqli_query($conn,$sql);

$hotels= mysqli_fetch_all($result, MYSQLI_ASSOC);






?>