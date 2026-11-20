 <!-- conexion con la base de datos -->

<?php 
    session_start();
    include_once $_SERVER['DOCUMENT_ROOT'] . '/student010/hotel/db/config/conn.php';
?>


<?php include 'templates/header.php'; ?>

<div class="container my-4" style="max-width: 90%">
    <!-- rooms -->
    <?php include  'form/rooms/form_room_disponible.php'; ?>
    <?php include 'form/rooms/form_room_book.php'; ?>

    <!-- customer -->
    <?php include 'form/customer/form_customer_insert.php';?>
    <?php include 'form/customer/form_customer_select.php';?>
</div>


<?php include 'templates/footer.php'; ?>
