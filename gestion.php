<?php
session_start();
include_once $_SERVER['DOCUMENT_ROOT'] . '/student010/hotel/db/config/conn.php';
include_once 'db/functions/function_alert.php';
include_once 'db/functions/function_validate.php';



if ($_SESSION['rol'] != 'admin') {
    header('Location: index.php');
    exit;
}
?>





<?php include 'templates/header.php' ?>


<div class="container-fluid my-4">

    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-sm p-3 mb-3"><?php include 'form/rooms/form_room_update.php' ?></div>
            <div class="card shadow-sm p-3 mb-3"><?php include 'form/rooms/form_room_delete.php' ?></div>
            <div class="card shadow-sm p-3 mb-3"><?php include 'form/rooms/form_room_insert.php' ?></div>
            <div class="card shadow-sm p-3 mb-3"><?php include 'form/customer/form_customer_delete.php' ?></div>
            <div class="card shadow-sm p-3 mb-3"><?php include 'form/customer/form_customer_update.php' ?></div>

        </div>

        <div class="col-md-7">

            <div class="card shadow-sm p-3 mb-3"><?php include 'form/customer/form_customer_select.php'; ?></div>
            <div class="card shadow-sm p-3 mb-3"><?php include 'form/rooms/form_room_select.php' ?></div>
            <div class="card shadow-sm p-3 mb-3"><?php include 'form/reservation/form_reservation_select.php' ?></div>
            <div class="card shadow-sm p-3 mb-3"><?php include 'form/hotels/form_hotel_select.php' ?></div>


        </div>

    </div>











</div>



<?php include 'templates/footer.php' ?>