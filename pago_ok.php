<?php session_start();

include 'templates/header.php';

?>


<div class="container my-5" style="max: width 500px;">
    <div class="card shadow-sm p-5 text-center">
        <i class="bi bi-check-circle-fill text-success" style="font-size: 70px;"></i>
        <h2 class="mt-3">¡Gracias por tu reserva, <?php echo $_SESSION['user']; ?>!</h2>
        <p class="text-muted">Tu pago se ha completado correctamente</p>
        <a href="reservar.php" class="btn btn-primary mt-3">Volver al Inicio</a>
    </div>
</div>



<?php include 'templates/footer.php'; ?>