
<h2 class="mt-5 mb-3">Consulta disponibilidad</h2>

<form action="" method="GET">

    <label class="form-label">Fecha de entrada:</label>
    <input type="date" name="date_in" class="form-control mb-3" value="<?php echo $_COOKIE['date_in'] ?? '' ?>" required>

    <label class="form-label">Fecha de salida:</label>
    <input type="date" name="date_out" class="form-control mb-3" value="<?php echo $_COOKIE['date_out'] ?? '' ?>" required>

    <input type="submit" name="submit" value="Consultar" class="btn btn-primary">

</form>


