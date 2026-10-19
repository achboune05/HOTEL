<?php

if($_SERVER['HTTP_HOST'] != 'localhost'){

    include 'db/conn_remote.php';
    return;
}




$conn = mysqli_connect('localhost', 'hotel', '1234', 'hotel', 3307);

if(!$conn){
    die('Error a la conexión' . mysqli_connect_error());
}


?>