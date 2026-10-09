
<h2>Inserte una Habitación:</h2>


<form action="" method="POST">
<label>Numero de hotel: </label>
<input type="number" name="hotel_id">


<label>Numero de habitacion:</label>
<input type="text" name="room_number">

<label>Tipo de habitacion:</label>
<input type="text" name="type">

<label>Precio por noche</label>
<input type="number" step="0,01" name="price_per_night">

<input type="submit" name="insertar" value="insertar">

</form>

<?php
if (isset($_POST['insertar'])) {
    include 'db/db_room_insert.php';
}
?>