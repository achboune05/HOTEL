<?php
session_start();
include_once $_SERVER['DOCUMENT_ROOT'] . '/student010/hotel/db/config/conn.php';
include_once 'db/functions/function_alert.php';
include_once 'db/functions/function_validate.php';
?>
<?php include 'templates/header.php' ?>



<div class="container my-4" style="max-width: 600px;">

    <?php include 'form/rooms/form_room_update.php' ?>
    <?php include 'form/rooms/form_room_delete.php' ?>
    <?php include 'form/rooms/form_room_select.php' ?>
    <?php include 'form/rooms/form_room_insert.php' ?>

    <?php include 'form/customer/form_customer_delete.php' ?>
    <?php include 'form/customer/form_customer_update.php' ?>
    
</div>



<?php include 'templates/footer.php' ?>