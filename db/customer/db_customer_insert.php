<?php 

$name = $_POST['name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$city = $_POST['city'];
$dni = $_POST['dni'];

$sql= "INSERT INTO `010_customer`(name,last_name,email,phone,city,dni)
        VALUES('$name','$last_name','$email','$phone','$city','$dni')";

if(mysqli_query($conn,$sql)){
    echo 'Cliente '.htmlspecialchars($name).'añadido exitosamente';
}else{
    echo 'Error'. mysqli_error($conn);
}








?>