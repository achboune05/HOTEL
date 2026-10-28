<?php

$sql = "SELECT * FROM `010_customer`";

$result= mysqli_query($conn,$sql);

$customers= mysqli_fetch_all($result, MYSQLI_ASSOC);

?>