<?php

session_start();
include_once $_SERVER['DOCUMENT_ROOT'] . '/student010/hotel/db/config/conn.php';

if ($_SESSION['rol'] != 'admin') {
    header('Location: index.html');
    exit;
}

if (isset($_GET['eliminar'])) {

    include 'db/customer/db_customer_delete.php';
}

include 'templates/header.php';
include 'db/customer/db_customer_select.php';


?>

<div class="container my-4">
    <div class="row mt-1">
        <?php foreach ($customers as $customer) { ?>
            <div class="col-md-4 mb-4">
                <div class="card h-10 p-3">
                    <img src="img/cliente.jpg" alt="customer" style="height: 180px;">
                    <div class="card-body">
                        <h3 class="card-title"><?php echo $customer['name']. ' '. $customer['last_name']; ?></h3>
                        <p class="card-text"><strong>Email: </strong><?php echo $customer['email']; ?></p>
                        <p class="card-text"><strong>Telefono: </strong><?php echo $customer['phone']; ?></p>
                        <p><strong>Ciudad: </strong><?php echo $customer['city']; ?></p>
                        <p><strong>Dni: </strong><?php echo $customer['dni']; ?></p>
                        <span class="badge bg-success mb-4">Activo</span>

                        <?php if ($_SESSION['rol'] == 'admin') { ?>
                            <div class="mt-2 d-flex gap-2">
                                <form action="editar_customer.php" method="GET">
                                    <input type="hidden" name="customer_id" value="<?php echo $customer['customer_id']; ?>">
                                    <button name="editar" class="btn btn-warning btn-sm">Editar</button>
                                </form>


                                <form action="" method="GET">
                                    <input type="hidden" name="customer_id" value="<?php echo $customer['customer_id']; ?>">
                                    <button name="eliminar" class="btn btn-danger btn-sm">Eliminar</button>

                                </form>
                            </div>


                        <?php } ?>




                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>





<?php include 'templates/footer.php';





?>