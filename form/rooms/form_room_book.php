<h2 class="mt-5 mb-3">Haz tu reserva</h2>

<form action="" method="POST">

    <label class="form-label">Fecha de inicio:</label>
    <input type="date" name="date_in" class="form-control mb-3">

    <label class="form-label">Fecha de Finalizacion:</label>
    <input type="date" name="date_out" class="form-control mb-3">

    <label class="form-label">Número de habitación:</label>
    <input type="number" name="room_id" class="form-control mb-3">

    <label class="form-label">ID del cliente:</label>
    <input type="number" name="customer" class="form-control mb-3">

    <input type="submit" name="enviar" value="Reservar" class="btn btn-primary">

</form>

<?php
if(isset($_POST['enviar'])){
    include 'db/rooms/db_room_book.php';
}
?>