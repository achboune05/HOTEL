<?php

$user = $_POST['user'];
$pass = $_POST['pass'];
$name = $_POST['name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$city = $_POST['city'];
$dni = $_POST['dni'];



$sql = "SELECT * FROM `010_users` WHERE user = '$user' AND pass='$pass'";
$result = mysqli_query($conn, $sql);


if (mysqli_num_rows($result) > 0) {
    echo 'Lo siento pero el usuario ' . $user . ' ya existe';
} else {

    $sql_customer = "INSERT INTO `010_customer`(name,last_name,email,phone,city,dni)
                    VALUES('$name','$last_name','$email','$phone','$city','$dni')";

        $result_customer= mysqli_query($conn,$sql_customer);

    if($result_customer){
        $customer_id = mysqli_insert_id($conn);

        $sqll = "INSERT INTO `010_users`(user,pass,customer_id) 
                 VALUES ('$user','$pass','$customer_id')";
        $resu = mysqli_query($conn, $sqll);


        if ($resu) {
            echo 'Usuario ' . $user . ' registrado correctamente';
        } else {
            echo 'Error ' . mysqli_error($conn);
        }


    }else{
        echo 'Error'.mysqli_error($conn);
    }    

}



