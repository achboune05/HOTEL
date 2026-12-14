<?php
$customer_id = $_GET['customer_id'] ?? $_POST['customer_id'];


$sql = "SELECT * FROM 010_customer WHERE customer_id = $customer_id";
$resultado = mysqli_query($conn, $sql);
$customer = mysqli_fetch_assoc($resultado);
