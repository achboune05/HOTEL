<?php
$user_login = $_POST['user_login'];
$pass_login = $_POST['pass_login'];


$sql = "SELECT * FROM `010_users` WHERE user= '$user_login' AND pass= '$pass_login'";

$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    echo 'Login correcto';
    header('Location: index.php');
    $_SESSION['user'] = $user_login;
} else {
    echo 'Lo siento pero el usuario: ' . $user_login . ' es incorrecto';
}
