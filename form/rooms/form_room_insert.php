<h2 class="mt-5 mb-3">Inserte una Habitación:</h2>

<form action="" method="POST" enctype="multipart/form-data">

    <label class="form-label">Numero de hotel:</label>
    <input type="number" name="hotel_id" class="form-control mb-3">

    <label class="form-label">Numero de habitacion:</label>
    <input type="text" name="room_number" class="form-control mb-3">

    <label class="form-label">Tipo de habitacion:</label>
    <select name="type" class="form-select mb-3">
        <option value="individual">Individual</option>
        <option value="doble">Doble</option>
        <option value="suite">Suite</option>
        <option value="chalet">chalet</option>
    </select>

    <label class="form-label">Precio por noche:</label>
    <input type="number" step="0.01" name="price_per_night" class="form-control mb-3">

    <label class="form-label">Inserte una imagen:</label>
    <input type="file" name="image_room" id="image_room">


    <input type="submit" name="insertar" value="insertar" class="btn btn-success">

</form>

<?php
if (isset($_POST['insertar'])) {
    include 'db/rooms/db_room_insert.php';
}
?>