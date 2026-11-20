<!-- conexion con la base de datos -->

<?php
session_start();
include_once $_SERVER['DOCUMENT_ROOT'] . '/student010/hotel/db/config/conn.php';
?>
<?php  include 'templates/header.php' ?>
<?php include 'db/functions/function_room.php'; ?>

<div class="container my-4" style="max-width: 600px">
    <?php include 'form/rooms/form_room_select.php'?>
    <?php   ?> 

</div>

<div class="container" >
<?php mostrarHabitaciones($conn); ?>
</div>

<?php  include 'templates/footer.php' ?>