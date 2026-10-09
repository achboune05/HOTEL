<h2 class="mt-5 mb-3">Consulta disponibilidad</h2>

<form action="" method="GET">

    <label class="form-label">Fecha de entrada:</label>
    <input type="date" name="date_in" class="form-control mb-3" required>

    <label class="form-label">Fecha de salida:</label>
    <input type="date" name="date_out" class="form-control mb-3" required>

    <input type="submit" name="submit" value="Reservar" class="btn btn-primary">

</form>

<?php
if(isset($_GET['submit'])){
    include 'db/db_room_disponible.php';
}
?>