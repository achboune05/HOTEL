



<form action="" method="GET">
    <label>Fecha de entrada:</label>
    <input type="date" name="date_in" required> 

    <label>Fecha de salida:</label>
    <input type="date" name="date_out" required>

    <input type="submit" name="submit" value="Reservar">


</form>

<?php
if(isset($_GET['submit'])){
    include 'db/db_room_disponible.php';
}
?>