<!-- conexion con la base de datos -->
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/student010/hotel/db/config/conn.php' ?>


<?php include 'templates/header.php'; ?>

<div class="container my-4" style="max-width: 600px">
   
    <?php include  'form/form_room_disponible.php' ?>
     <?php include 'form/form_room_book.php' ?>

</div>


<?php include 'templates/footer.php'; ?>
