<h2 class="mt-5 mb-3">Habitaciones</h2>

<?php include 'db/rooms/db_room_select.php'; ?>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID Room</th>
            <th>ID Hotel</th>
            <th>Número</th>
            <th>Tipo</th>
            <th>Precio por noche</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($rooms as $room){ ?>
            <tr>
                <td><?php echo $room['room_id']; ?></td>
                <td><?php echo $room['hotel_id']; ?></td>
                <td><?php echo $room['room_number']; ?></td>
                <td><?php echo $room['type']; ?></td>
                <td><?php echo $room['price_per_night']; ?> €</td>
            </tr>
        <?php } ?>
    </tbody>
</table>