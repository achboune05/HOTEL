<?php   

$customer_id = $_POST['customer_id'];


    $email= $_POST['email'];
    $phone= $_POST['phone'];
    $city= $_POST['city'];
    $dni= $_POST['dni'];

    if(validarEmail($email) == false){
    
        $error_email = 'El email debe incluir un arroba';

    

    }else{
         $sql1 = "UPDATE `010_customer`
            SET name = email = '$email', phone = '$phone', city = '$city', dni = '$dni'
            WHERE customer_id = $customer_id";


        if(mysqli_query($conn,$sql1)){
            echo 'Actualización correcta';
        }else{
            echo 'Conexión incorrecta'. mysqli_error($conn);
        }

    }

    




   






?>