<h2>Eliminar Habitacion</h2>

<form action="" method="POST">

<label>Numero habitación:</label>
<input type="number" name="numero">


<input type="submit" name="eliminar" value="eliminar">

<?php
if(isset($_POST['eliminar'])){
    include 'db/db_room_delete.php';
}
?>


</form>



