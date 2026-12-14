<?php
session_start();
include_once $_SERVER['DOCUMENT_ROOT'] . '/student010/hotel/db/config/conn.php';
include 'db/rooms/db_room_edit.php';

if(isset($_POST['actualizar'])){
    include 'db/rooms/db_room_update.php';
}




?>



<?php include 'templates/header.php'; ?>


<div class="container mt-4" style="max-width:500px">
    <div class="card shadow-sm p-4">

        <img src="img/<?php echo $room['type'] ?>.jpg" alt="tipo_habitacion" style="height:300px; object-fit:cover; width: 100%">


        <form action="" method="POST">
            <input type="hidden" name="room_id" value="<?php echo $room['room_id'] ?>">


            <label class="form-label">Numbero de Habitación:</label>
            <input class="form-control mb-3" type="number" name="room_number" value="<?php echo $room['room_number'] ?>">

            <label class="form-label">Tipo de Habitacion:</label>
            <select class="form-select mb-3" name="type">
                <option value="individual" <?php if ($room['type'] == 'individual') echo 'selected'; ?>>Individual</option>
                <option value="doble" <?php if ($room['type'] == 'doble') echo 'selected'; ?>>Doble</option>
                <option value="suite" <?php if ($room['type'] == 'suite') echo 'selected'; ?>>Suite</option>
            </select>


            <label class="form-label">Precio de Habitacion:</label>
            <input class="form-control" type="number" name="price_per_night" value="<?php echo $room['price_per_night']; ?>">


            <input type="submit" name="actualizar" value="Actualizar" class="btn btn-primary mt-3">
            
            <a href="reservar.php?date_in=<?php echo $_COOKIE['date_in']; ?>&date_out=<?php echo $_COOKIE['date_out'];?>&submit=Consultar" class="btn btn-secondary mt-3">Volver</a>

            
        </form>
    </div>
</div>


<?php include 'templates/footer.php' ?>