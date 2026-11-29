<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT'] . '/student010/hotel/db/config/conn.php');

$type_room = $_POST['type_room'];
$room_number = $_POST['room_number'];
$date_in = $_POST['date_in'];
$date_out = $_POST['date_out'];
$price_per_night = $_POST['price_per_night'];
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
                <button class="btn btn-primary w-100 mt-2">Confirmar Reserva</button>

            </div>
        </aside>
    </section>
</div>



<?php include 'templates/footer.php'; ?>