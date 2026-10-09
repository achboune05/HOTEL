
<h2>Haz tu reserva</h2>

<form action="" method="POST">

<label>Fecha de inicio:</label>
<input type="date" name="date_in">

<label>Fecha de Finalizacion:</label>
<input type="date" name="date_out">

<label>Número de habitación:</label>
<input type="number" name="room_id">

<label>Nombre de la persona:</label>
<input type="text" name="customer">

<input type="submit" name="enviar" value="enviar">


</form>

<?php

if(isset($_POST['enviar'])){
    include 'db_room_book.php';
}


?>