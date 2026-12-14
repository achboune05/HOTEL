<?php

session_start();
include_once $_SERVER['DOCUMENT_ROOT'] . '/student010/hotel/db/config/conn.php';
include 'templates/header.php';
if ($_SESSION['rol'] != 'admin') {
    header('Location: index.html');
    exit;
}


include 'db/customer/db_customer_selection.php';
include_once 'db/functions/function_validate.php';

if(isset($_POST['actualizar'])){
    include 'db/customer/db_customer_upd.php';
}




?>
<div class="container mt-4" style="max-width: 400px;">
    <div class="card shadow-sm p-4">

        <img src="img/cliente.jpg" alt="customer" style="height: 180px;">
        
        <form action="" method="POST">
            <input type="hidden" name="customer_id" value="<?php echo $customer['customer_id'] ?>">

            <label for="form-label">Email: </label>
            <input class="form-control mb-3" type="text" name="email" value="<?php echo $customer['email']; ?>">

            <label for="form-label">Telefono: </label>
            <input class="form-control mb-3" type="text" name="phone" value="<?php echo $customer['phone']; ?>">

            <label for="form-label">Ciudad: </label>
            <input class="form-control mb-3" type="text" name="city" value="<?php echo $customer['city']; ?>">

            <label for="form-label">Dni: </label>
            <input class="form-control mb-3" type="text" name="dni" value="<?php echo $customer['dni']; ?>">

            <input type="submit" name="actualizar" value="Actualizar" class="btn btn-primary">
                <a href="clientes.php" class="btn btn-secondary mt-">Volver</a>
        </form>
    </div>
</div>




<?php include 'templates/footer.php' ?>