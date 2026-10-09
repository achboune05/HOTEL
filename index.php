<?php

// Connect to database 
$conn = mysqli_connect('localhost', 'hotel', '1234', 'hotel', 3307);


 //check connection 

 if(!$conn){
    echo 'Connection error: '. mysqli_connect_error();
 }

// write query fro all pizzas
$sql = 'SELECT customer_id,name,last_name,email FROM customer';

//make query & get result 

$result = mysqli_query($conn, $sql);

$customers = mysqli_fetch_all($result, MYSQLI_ASSOC);

// print 
print_r($customers);

?>

<!DOCTYPE html>
<html>

<?php include 'templates/header.php'; ?>


<div class="container my-4" style="max-width: 600px;">

    <?php include 'form/form_room_disponible.php'; ?>
    <?php include 'form/form_room_book.php'; ?>
    <?php include 'form/form_room_select.php'; ?>
    <?php include 'form/form_room_insert.php'; ?>
    <?php include 'form/form_room_update.php'; ?>
    <?php include 'form/form_room_delete.php'; ?>

</div>

<?php include 'form/form_room_book.php'; ?>



<?php include 'form/form_room_select.php'; ?>


<?php include 'templates/footer.php'; ?>

</html>

<!-- //1. recoge los datos del from 
//2. Comprobar si la habitacion esta libxml_get_errors
//3. si esta libre, guardamos la reserva 
//4. mostrar mensaje -->