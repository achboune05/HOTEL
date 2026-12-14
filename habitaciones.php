<!-- conexion con la base de datos -->

<?php
session_start();
include_once $_SERVER['DOCUMENT_ROOT'] . '/student010/hotel/db/config/conn.php';

if($_SESSION['rol'] != 'admin'){
    header('Location: index.php');
    exit;
}




?>
<?php  include 'templates/header.php' ?>
<?php include 'db/functions/function_room.php'; ?>
<?php include 'db/rooms/db_room_select.php' ?>

<div class="container my-4">
<div class="row mt-1" id="habitaciones">
        <?php foreach ($rooms as $room) { ?>
            <div class="col-md-4 mb-4">
                <div class="card h-10">
                    <img src="img/<?php echo $room['type']; ?>.jpg" class="card-img-top" style="height:200px; object-fit:cover">
                    <div class="card-body">
                        <h5 class="card-title">Habitacion:<?php echo $room['room_number']; ?></h5>
                        <p class="card-text">Tipo:<?php echo $room['type']; ?></p>
                        <p class="card-text fw-bold"><?php echo $room['price_per_night'] ?? ''; ?> €/ noche</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-success">Disponibles</span>

                            
                        </div>

                        <?php if ($_SESSION['rol'] == 'admin') { ?>
                            <div class="mt-2 d-flex gap-2">
                                <form action="editar_habitacion.php" method="GET">
                                    <input type="hidden" name="room_id" value="<?php echo $room['room_id'] ?>">
                                    <button name="editar" class="btn btn-warning btn-sm">Editar</button>
                                </form>
                                <form action="#habitaciones" method="GET">
                                    <input type="hidden" name="numero" value="<?php echo $room['room_id']; ?>">
                                    <input type="hidden" name="submit" value="Consultar">
                                    <button name="eliminar" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </div>
                        <?php } ?>

                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>



<?php  include 'templates/footer.php' ?>