<?php   

$customer_id= $_POST['customer_id'];



if(isset($_POST['update'])){

    $nameN= $_POST['nameN'];
    $last_nameN= $_POST['last_nameN'];
    $emailN= $_POST['emailN'];
    $phoneN= $_POST['phoneN'];
    $cityN= $_POST['cityN'];
    $dniN= $_POST['dniN'];

    if(validarEmail($emailN) == false){
    
        $error_email = 'El email debe incluir un arroba';

    

    }else{
         $sql1 = "UPDATE `010_customer`
            SET name = '$nameN', last_name = '$last_nameN', email = '$emailN', phone = '$phoneN', city = '$cityN', dni = '$dniN'
            WHERE customer_id = $customer_id";


        if(mysqli_query($conn,$sql1)){
            echo 'Actualización correcta';
        }else{
            echo 'Conexión incorrecta'. mysqli_error($conn);
        }

    }

    




   
}



if(isset($_POST['send_update']) || isset($_POST['update'])){
    $sql=   "SELECT customer_id,name,last_name,email,phone,city,dni 
            FROM `010_customer` 
            WHERE customer_id = $customer_id";



    if($resultado= mysqli_query($conn,$sql)){
        $cliente= mysqli_fetch_assoc($resultado);

        $customer_id = $cliente['customer_id'];
        $name = $cliente['name'];
        $last_name= $cliente['last_name'];
        $email= $cliente['email'];
        $phone= $cliente['phone'];
        $city= $cliente['city'];
        $dni= $cliente['dni'];

     

    }else{
        echo 'Conexión incorrecta'. mysqli_error($conn);
    }
}





?>