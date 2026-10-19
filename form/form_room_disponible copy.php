<h2 class="mt-5 mb-3">Consulta disponibilidad</h2>

<form action="" method="GET">

    <label class="form-label">Fecha de entrada:</label>
    <input type="date" name="date_in" class="form-control mb-3" required>

    <label class="form-label">Fecha de salida:</label>
    <input type="date" name="date_out" class="form-control mb-3" required>

    <input type="submit" name="submit" value="Consultar" class="btn btn-primary">

</form>


<?php
if(isset($_GET['submit'])){
    include 'db/db_room_disponible.php';
?>


<table class="table table-striped">
        <thead>
            <tr>
                <th>room_id</th>
                <th>hotel_id</th>
                <th>room_number</th>
                <th>type</th>
                <th>price_per_night</th>
            </tr>
        </thead>
    <tbody>
     <?php foreach($libres as $libre) { ?>
                <tr>
                    <td><?php  echo $libre['room_id']; ?></td>
                    <td><?php  echo $libre['hotel_id']; ?></td>
                    <td><?php  echo $libre['room_number']; ?></td>
                    <td><?php  echo $libre['type']; ?></td>
                    <td><?php  echo $libre['price_per_night']; ?></td>
                </tr>
           
    <?php } ?>

     </tbody>
    </table>
    
<?php } ?>