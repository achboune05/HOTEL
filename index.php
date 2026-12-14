<?php
session_start();
include_once $_SERVER['DOCUMENT_ROOT'] . '/student010/hotel/db/config/conn.php';
include 'templates/header.php';
if (isset($_SESSION['user'])) {


?>

    <!DOCTYPE html>
    <html>

    <!-- temporal -->




    <!-- temporal !!  -->



    <div class="container text-center my-5">

        <a href="reservar.php" class="btn btn-primary">Reservar</a>
        <a href="habitaciones.php" class="btn btn-primary">Habitaciones</a>

        <?php if ($_SESSION['rol'] == 'admin') { ?>
            <a href="gestion.php" class="btn btn-primary">Gestion</a>
        <?php } ?>


    </div>





    </html>


<?php

} else {

    if (isset($_GET['form']) && $_GET['form'] == 'login') {
        include 'form/form_login.php';
    } else {
        include 'form/form_register.php';
    }
}

include 'templates/footer.php';

?>