<h1 class="mt-5 mb-3">Alta Cliente</h1>

<form action="" method="POST">

<label class="form-label">Nombre:</label>
<input type="text" name="name" class="form-control mb-3">

<label class="form-label">Apellido:</label>
<input type="text" name="last_name" class="form-control mb-3">

<label class="from-label">Email:</label>
<input type="email" name="email" class="form-control mb-3">

<label class="form-label">Número Móvil:</label>
<input type="text" name="phone" class="form-control mb-3">

<label class="form-label">Cuidad:</label>
<input type="text" name="city" class="form-control mb-3">

<label for="form-label">Número de Identificación:</label>
<input type="text" name="dni" class="form-control mb-3">

<input type="submit" name="enviarr" value="Reservar Cliente" class="btn btn-primary">
</form>


<?php 
if(isset($_POST['enviarr'])){
    include 'db/customer/db_customer_insert.php';
}

?>