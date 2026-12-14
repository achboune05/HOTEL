<?php session_start();
include_once($_SERVER['DOCUMENT_ROOT'] . '/student010/hotel/db/config/conn.php');

include_once 'db/functions/function_myreservations.php';
$customer_id= $_SESSION['customer_id'];


include 'templates/header.php';


?>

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