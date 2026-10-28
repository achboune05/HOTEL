<h1 class="mt-5 mb-3">Eliminar Cliente</h1>


<form action="" method="POST">
    <label for="form-label">Identificador del Cliente:</label>
    <input type="number" name="customer_id" class="form-control mb-3">

    <input type="submit" name="elimi" value="eliminar" class="btn btn-danger">
</form>
   <?php
    if(isset($_POST['elimi'])){
        include 'db/customer/db_customer_delete.php';
    }
   ?>
