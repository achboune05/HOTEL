<?php

$customer_id = $_POST['customer_id'];

$sql= "DELETE FROM `010_customer` WHERE customer_id = $customer_id";

if(mysqli_query($conn,$sql)){
    echo 'Customer '.$customer_id.' eliminado existosamente';
}else {
    echo 'Error'. mysqli_connect_error();
}

?>