
<?php

$date_in= $_POST['date_in'];
$date_out= $_POST['date_out'];
$room_id= $_POST['room_id'];
$customer_id = $_SESSION['customer_id'];


$sql = "SELECT * FROM 010_reservations WHERE room_id='$room_id' AND date_in <'$date_out' AND date_out>'$date_in'";
$result= mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){
    echo 'Ocupado';
}else{
    $sql= "INSERT INTO 010_reservations (customer_id,room_id,date_in,date_out)
            VALUES('$customer_id','$room_id','$date_in','$date_out')";
        mysqli_query($conn,$sql);
        echo 'Reservado Exitosamente';
}



?>