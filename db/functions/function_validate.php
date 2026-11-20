<?php 

function validarEmail($var_email){
    if(filter_var($var_email, FILTER_VALIDATE_EMAIL)){
        return true;
    }else{
        return false;
    }
}

?>