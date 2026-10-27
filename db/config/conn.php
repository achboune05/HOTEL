<?php

$conn = mysqli_connect('localhost', 'hotel', '1234', 'hotel', 3307);

if(!$conn){
    echo 'Error a la conexion local'. mysqli_connect_error();
}
?>