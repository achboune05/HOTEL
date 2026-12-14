<?php
if (isset($_GET['submit'])) {
    include 'db/rooms/db_room_disponible.php';
?>

<?php

if (isset($_GET['eliminar'])) {
    include 'db/rooms/db_room_delete.php';
}

?>

    <div class="row mt-1" id="habitaciones">
        <?php foreach ($libres as $libre) { ?>
            <div class="col-md-4 mb-4">
                <div class="card h-10">
                    <img src="img/<?php echo $libre['type']; ?>.jpg" class="card-img-top" style="height:200px; object-fit:cover">
                    <div class="card-body">
                        <h5 class="card-title">Habitacion:<?php echo $libre['room_number']; ?></h5>
                        <p class="card-text">Tipo:<?php echo $libre['type']; ?></p>
                        <p class="card-text fw-bold"><?php echo $libre['price_per_night'] ?? ''; ?> €/ noche</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-success">Disponibles</span>

                            
                            <?php if ($_SESSION['rol'] == 'customer') { ?>


                                <form action="reservar_confirmar.php" method="POST">
                                    <input type="hidden" name="price_per_night" value="<?php echo $libre['price_per_night']; ?>">
                                    <input type="hidden" name="type_room" value="<?php echo $libre['type']; ?>">
                                    <input type="hidden" name="room_number" value="<?php echo $libre['room_number']; ?>">
                                    <input type="hidden" name="room_id" value="<?php echo $libre['room_id']; ?>">
                                    <input type="hidden" name="date_in" value="<?php echo $_GET['date_in']; ?>">
                                    <input type="hidden" name="date_out" value="<?php echo $_GET['date_out']; ?>">
                                    <button class="btn btn-primary">Reservar</button>
                                </form>


                            <?php } ?>
                        </div>

                        <?php if ($_SESSION['rol'] == 'admin') { ?>
                            <div class="mt-2 d-flex gap-2">
                                <form action="editar_habitacion.php" method="GET">
                                    <input type="hidden" name="room_id" value="<?php echo $libre['room_id'] ?>">
                                    <button name="editar" class="btn btn-warning btn-sm">Editar</button>
                                </form>
                                <form action="#habitaciones" method="GET">
                                    <input type="hidden" name="numero" value="<?php echo $libre['room_id']; ?>">
                                    <input type="hidden" name="date_in" value="<?php echo $_GET['date_in']; ?>">
                                    <input type="hidden" name="date_out" value="<?php echo $_GET['date_out']; ?>">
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

<?php } ?>