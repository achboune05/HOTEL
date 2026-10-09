
<h2>Actualizar habitación</h2>

<form action="" method="POST">
<label>ID de la habitacion:</label>
<input type="number" name="numero">

<label>Nuevo tipo</label>
<input type="text" name="tipo">

<label>Nuevo Precio por Noche:</label>
<input type="number" name="precio">


<input type="submit" name="actualizar" value="actualizar">

</form>


<?php

if(isset($_POST['actualizar'])){
    include 'db/db_room_update.php';
}



?>