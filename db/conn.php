<?php

$conn = mysqli_connect('localhost', 'hotel', '1234', 'hotel', 3307);

if(!$conn){
    die('Error a la conexión' . mysqli_connect_error());
}


?>