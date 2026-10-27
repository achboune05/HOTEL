<?php

function mostrarHabitaciones($conn){

    $sql= "SELECT * FROM 010_rooms";

    $results = mysqli_query($conn,$sql);


?>

<table class="table table-stripe">
    <thead>
        <tr>
            <th>Habitacion_id</th>
            <th>Hotel_id</th>
            <th>Numero de Habitacion</th>
            <th>Tipo</th>
            <th>Precio por Noche</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($results as $room){ ?>
        <tr>
            <td><?php echo $room['room_id'];?></td>
            <td><?php echo $room['hotel_id'];?></td>
            <td><?php echo $room['room_number'];?></td>
            <td><?php echo $room['type'];?></td>
            <td><?php echo $room['price_per_night'];?></td>
        </tr>
        <?php } ?>
    </tbody>

</table>
    <!-- foreach($results as $room){
        echo $room['room_id'].'-'.$room['hotel_id'].'-'.$room['room_number'].'-'.$room['type'].'-'.$room['price_per_night'].'';
    } -->





<?php
}


?>