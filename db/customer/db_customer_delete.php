<?php

$customer_id = $_POST['customer_id'] ?? $_GET['customer_id'];

$sql= "DELETE FROM `010_customer` WHERE customer_id = $customer_id";

if(mysqli_query($conn,$sql)){
}else {
    echo 'Error'. mysqli_connect_error();
}

?>