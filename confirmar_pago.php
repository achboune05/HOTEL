<?php
session_start();

include_once($_SERVER['DOCUMENT_ROOT'] . '/student010/hotel/db/config/conn.php');
include_once 'db/functions/function_alert.php';

$room_id = $_POST['room_id'];
$date_in = $_POST['date_in'];
$date_out = $_POST['date_out'];
$type_room = $_POST['type_room'];
$room_number = $_POST['room_number'];
$price_per_night = $_POST['price_per_night'];

include 'templates/header.php';




if (isset($_POST['pagar'])) {

    if ($_POST['tarjeta'] == '' || $_POST['caducidad'] == '' || $_POST['cvc'] == '' || $_POST['nombre'] == '') {
    
        alert('Rellena todos los campos de la tarjeta');
    } else {
        include 'db/rooms/db_room_book.php';
        header('Location: pago_ok.php');
        exit;
    }
}


?>



<div class="container my-4">

    <div class="row align-items-center" style="height: 80vh;">


        <div class="col-md-8">
            <div class="card shadow-sm p-4">
                <div class="row">
                    <div class="col-md-5">
                        <img src="img/<?php echo $type_room ?>.jpg" alt="type_room" style="height:300px; object-fit:cover; width:100%" class="rounded mb-3">
                    </div>

                    <div class="col-md-7">
                        <h3 class="mb-1">Habitacion <?php echo $type_room . ' - Numero ' . $room_number ?></h3>
                        <p class="text-muted mb-1 mt-3"><strong>Fechas del: </strong><?php echo $date_in . ' hasta ' . $date_out ?></p>
                        <div class="card shadow-sm p-4 mt-4">
                            <p class="text-muted"><strong>Descripción:</strong> Disfruta de una estancia cómoda y relajante en Menorca, en un entorno privilegiado y cerca de las calas mas bonitas de la isla. Descubre sus aguas cristalinas, sus paisajes naturales y sus encantadores rincones mediterranios.</p>
                        </div>
                        <p class="mb-1 mt-4"><strong>Precio por Noche: </strong><?php echo $price_per_night ?></p>
                    </div>
                </div>
            </div>




        </div>



        <div class="col-md-4">
            <div class="card shadow-sm p-4">
                <form class="form-label" action="" method="POST">


                    <p class="text-center fw-bold">Pagar con tarjeta</p>

                    <label class="fw-bold">Detalles de la tarjeta:</label>
                    <div class="position-relative">
                        <input class="form-control" type="text" name="tarjeta" placeholder="1234 1234 1234 1234">
                        <div class="position-absolute top-50 end-0 translate-middle-y me-2">
                            <img src="https://img.icons8.com/color/24/visa.png">
                            <img src="https://img.icons8.com/color/24/mastercard.png">
                            <img src="https://img.icons8.com/color/24/amex.png">
                            <img src="https://img.icons8.com/color/24/discover.png">
                        </div>
                    </div>


                    <div class="row g-0">
                        <div class="col-6">
                            <input class="form-control mb-3" type="text" name="caducidad" placeholder="MM/YY">
                        </div>
                        <div class="col-6">
                            <input class="form-control mb-3" type="text" name="cvc" placeholder="CVC">
                        </div>
                    </div>

                    <label class="fw-bold">Nombre del titular</label>
                    <input class="form-control mb-3" type="text" name="nombre">

                    <select class="form-select" name="pais">
                        <option value="spain">España</option>
                        <option value="portugal">Portugal</option>
                        <option value="french">Francia</option>
                    </select>


                    <input class="form-control" type="text" name="postal" placeholder="Codigo Postal">



                    <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">
                    <input type="hidden" name="date_in" value="<?php echo $date_in; ?>">
                    <input type="hidden" name="date_out" value="<?php echo $date_out; ?>">
                    <input type="hidden" name="type_room" value="<?php echo $type_room; ?>">
                    <input type="hidden" name="room_number" value="<?php echo $room_number; ?>">
                    <input type="hidden" name="price_per_night" value="<?php echo $price_per_night; ?>">



                    <input type="submit" name="pagar" value="Pagar" class="btn btn-primary w-100 mt-3">


                </form>
            </div>
        </div>
    </div>

</div>


<?php



include_once 'templates/footer.php';




?>