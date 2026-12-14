<h1 class="mt-5 mb-3">Reservas</h1>

<?php include 'db/reservation/db_reservation.php'; ?>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>CLIENTE</th>
            <th>NUMERO DE HABITACION</th>
            <th>Email</th>
            <th>Número Móvil</th>
            <th>Ciudad</th>
            <th>Date in</th>
            <th>Date out</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($reservations as $reservation) { ?>
            <tr>
                <td><?php echo $reservation['reservation_id']; ?></td>
                <td><?php echo $reservation['name']; ?></td>
                <td><?php echo $reservation['room_number']; ?></td>
                <td><?php echo $reservation['email']; ?></td>
                <td><?php echo $reservation['phone']; ?></td>
                <td><?php echo $reservation['city']; ?></td>
                <td><?php echo $reservation['date_in']; ?></td>
                <td><?php echo $reservation['date_out']; ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>