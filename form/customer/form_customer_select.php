<h1 class="mt-5 mb-3">Clientes Registrados</h1>

<?php include 'db/customer/db_customer_select.php' ?>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Email</th>
            <th>Número Móvil</th>
            <th>Ciudad</th>
            <th>Número de Identificación</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <?php foreach($customers as $customer) {?>
            <td><?php echo $customer['customer_id']; ?></td>
            <td><?php echo $customer['name']; ?></td>
            <td><?php echo $customer['last_name']; ?></td>
            <td><?php echo $customer['email']; ?> </td>
            <td><?php echo $customer['phone'];  ?></td>
            <td><?php echo $customer['city'];  ?> </td>
            <td><?php echo $customer['dni'];  ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>