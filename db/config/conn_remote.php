<?php

$conn= mysqli_connect('remotehost.es','dwesuser1234','DWES20261014ftp33!','dweshoteldb');

if(!$conn){
    echo 'Error a la conexion remota'. mysqli_connect_error();
}

?>