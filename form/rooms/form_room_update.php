<h2 class="mt-5 mb-3">Actualizar habitación</h2>

<form action="" method="POST">

    <label class="form-label">ID de la habitacion:</label>
    <input type="number" name="room_id" class="form-control mb-3">

    <label class="form-label">Numero de la Habitacion:</label>
    <input type="number" name="room_number" class="form-control mb-3">

    <label class="form-label">Nuevo tipo:</label>
    <select name="type" class="form-select mb-3">
        <option value="individual">Individual</option>
        <option value="doble">Doble</option>
        <option value="suite">Suite</option>
    </select>

    <label class="form-label">Nuevo Precio por Noche:</label>
    <input type="number" step="0.01" name="price_per_night" class="form-control mb-3">

    <input type="submit" name="actualizar" value="actualizar" class="btn btn-warning">

</form>

<?php
if(isset($_POST['actualizar'])){
    include 'db/rooms/db_room_update.php';
}
?>