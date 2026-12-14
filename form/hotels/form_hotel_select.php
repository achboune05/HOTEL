<h2 class="mt-5 mb-3">Hoteles</h2>

<?php include 'db/hotels/db_hotel_select.php'; ?>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Hotel_id</th>
            <th>Hotel_name</th>
            <th>City</th>
            <th>Address</th>
            <th>Zip</th>
            <th>Country</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($hotels as $hotel){ ?>
            <tr>
                <td><?php echo $hotel['hotel_id']; ?></td>
                <td><?php echo $hotel['hotel_name']; ?></td>
                <td><?php echo $hotel['city']; ?></td>
                <td><?php echo $hotel['address']; ?> €</td>
                <td><?php echo $hotel['zip']; ?> €</td>
                <td><?php echo $hotel['country']; ?> €</td>

            </tr>
        <?php } ?>
    </tbody>
</table>