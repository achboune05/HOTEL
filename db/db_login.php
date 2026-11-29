<?php
$user_login = $_POST['user_login'];
$pass_login = $_POST['pass_login'];


$sql = "SELECT * FROM `010_users` WHERE user= '$user_login' AND pass= '$pass_login'";

$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    $_SESSION['user'] = $user_login;

    $handel = fopen('logs/user_admin.txt', 'a');

    fwrite($handel, 'Usuario:' . $user_login . ' - EXITOSO - ' . date('d/m/y H:i:s') . "\n");

    fclose($handel);




    header('Location: index.php');
    exit;
} else {

    $handel= fopen('logs/user_admin.txt' ,'a');

    fwrite($handel, 'Usuario: '. $user_login . '- FALLIDO -'. date('d/m/y H:i:s'). "\n");

    echo 'Lo siento pero el usuario: ' . $user_login . ' es incorrecto';
}
