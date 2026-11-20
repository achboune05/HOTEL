<h2 class="mt-5 mb-3">Consulta disponibilidad</h2>

<form action="" method="GET">

    <label class="form-label">Fecha de entrada:</label>
    <input type="date" name="date_in" class="form-control mb-3" required>

    <label class="form-label">Fecha de salida:</label>
    <input type="date" name="date_out" class="form-control mb-3" required>

    <input type="submit" name="submit" value="Consultar" class="btn btn-primary">

</form>


<?php
if (isset($_GET['submit'])) {
    include 'db/rooms/db_room_disponible.php';
?>


    <div class="row mt-1">
        <?php foreach ($libres as $libre) { ?>
            <div class="col-md-4 mb-4">
                <div class="card h-10">
                    <img src="img/<?php echo $libre['type']; ?>.jpg" class="card-img-top" style="height:200px; object-fit:cover">
                    <div class="card-body">
                        <h5 class="card-title">Habitacion:<?php echo $libre['room_number']; ?></h5>
                        <p class="card-text">Tipo:<?php echo $libre['type']; ?></p>
                        <p class="card-text fw-bold"><?php echo $libre['price_per_night']; ?> €/ noche</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-success">Disponibles</span>
                            <button class="btn btn-primary">Reservar</button>
                        </div>

                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

<?php } ?>