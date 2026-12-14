<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT'] . '/student010/hotel/db/config/conn.php');
include_once 'db/functions/function_myreservations.php';
include 'db/reservation/db_reservation.php';

$type_room = $_POST['type_room'];
$room_number = $_POST['room_number'];
$date_in = $_POST['date_in'];
$date_out = $_POST['date_out'];
$price_per_night = $_POST['price_per_night'];
$room_id= $_POST['room_id'];
$customer_id= $_SESSION['customer_id'];

?>


<?php include 'templates/header.php'; ?>

<style>
    body {
        background-color: #c9e3ed;
    }
</style>

<div class="container card shadow-sm p-3 mt-5">
    <section class="row p-4">
        <section class="col-md-9">
            <div class="row ">
                <article class="col-md-6 ">
                    <img src="img/<?php echo $type_room; ?>.jpg" alt="hola" class="w-100 rounded" style="height: 220px; object-fit:cover;">
                </article>
                <article class="col-md-6">
                    <h3>Habitación <?php echo $type_room ?></h3>
                    <p class="text-muted">Disfruta de una estancia cómoda y relajante en Menorca, en un entorno privilegiado y cerca de las calas mas bonitas de la isla. Descubre sus aguas cristalinas, sus paisajes naturales y sus encantadores rincones mediterranios.</p>
                    <p><span class="fw-bold text-warning">Advertencia:</span> Se recomienda reservar con antelación, especialmente durante temporada alta, debido a la alta demanda de alojamientos en Menorca.</p>
                </article>
            </div>
        </section>

        <aside class="col-md-3">
            <div class="card shadow-sm p-3">
                <p class="mb-1">Habitacion Nº<strong><?php echo $room_number ?></strong></p>
                <p class="text-muted mb-1"><?php echo 'Fechas del: ' . $date_in . ' hasta ' . $date_out ?></p>
                <p class="mb-1">Cliente: <strong><?php echo $_SESSION['user']; ?></strong></p>
                <p class="text-primary"><strong><?php echo 'Precio por noche: ' . $price_per_night ?></strong></p>
                <form action="confirmar_pago.php" method="POST">
                    <input type="hidden" name="room_id" value="<?php echo $room_id?>">
                    <input type="hidden" name="date_in" value="<?php echo $date_in?>">
                    <input type="hidden" name="date_out" value="<?php echo $date_out?>">
                    <input type="hidden" name="type_room" value="<?php echo $type_room; ?>">
                    <input type="hidden" name="room_number" value="<?php echo $room_number; ?>">
                    <input type="hidden" name="price_per_night" value="<?php echo $price_per_night; ?>">
                    <input type="submit" name="confirmar" value="Confirmar Reservas" class="btn btn-primary">
                    
                </form>
            </div>
        </aside>
    </section>
</div>
<?php $myreservations= myReservations($conn,$customer_id); ?>

<div class="container mt-4">
    <div class="row">
        <h3>Mis Reservas</h3>
        <?php foreach($myreservations as $myreservation) {?>
            <div class="col-md-4 mb-4">
            <div class="card bg-white shadow-sm p-3">
                <img src="img/<?php echo $myreservation['type']; ?>.jpg" class="card-img-top" style="height:200px; object-fit:cover">
                <div class="card-body">
                <h5 class="card-title text-capitalize"><?php echo 'Habitación'.' '. $myreservation['type'].' número: '. $myreservation['room_number']  ; ?></h5>
                <p class="card-muted mb-1">Del <?php echo $myreservation['date_in']; ?> al <?php echo $myreservation['date_out']; ?> </p>
                <p class="text-primary fw-bold mb-0"><?php echo $myreservation['price_per_night']; ?> €/noche</p>  
                </div>
            </div>
            </div>
            <?php } ?>
    </div>
</div>





<?php if(isset($_POST['confirmar'])){
    include 'db/rooms/db_room_book.php';
} ?>

<?php include 'templates/footer.php'; ?>


