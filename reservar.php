 <!-- conexion con la base de datos -->

 <?php
    session_start();
    include_once $_SERVER['DOCUMENT_ROOT'] . '/student010/hotel/db/config/conn.php';

    if (isset($_GET['submit'])) {
        setcookie('date_in', $_GET['date_in'], time() + 3600);
        setcookie('date_out', $_GET['date_out'], time() + 3600);
    }
    ?>


 <?php include 'templates/header.php'; ?>


 <div style="background-image: url('img/fondo.jpg'); background-size:cover; background-position:center; height: 90vh; display:flex; justify-content:center;">

     <div class="card shadow p-4" style="max-width: 500px; margin: auto; background: rgba(255, 255, 255, 0.9)">
         <?php include  'form/rooms/form_room_disponible.php'; ?>
     </div>
 </div>


 <div class="container">
     <?php include 'form/rooms/form_room_cards.php'; ?>
 </div>


<?php if ($_SESSION['rol'] == 'admin') { ?>
 <div class="container mb-4" style="max-width: 70%">
     <?php if ($_SESSION['rol'] == 'admin') 
            include 'form/rooms/form_room_book.php';
            include 'form/customer/form_customer_insert.php'; 
        ?>
 </div>

 <?php } ?>





 <?php include 'templates/footer.php'; ?>