<h2 class="mt-5 mb-3">Eliminar Habitacion</h2>

<form action="" method="POST">

    <label class="form-label">Numero habitación:</label>
    <input type="number" name="numero" class="form-control mb-3">

    <input type="submit" name="eliminar" value="eliminar" class="btn btn-danger">

</form>

<?php
if(isset($_POST['eliminar'])){
    include 'db/rooms/db_room_delete.php';
}
?>