

<div class="container my-4" style="max-width: 600px;">
    <h1 class="mt-5 mb3">Login</h1>

    <form action="" method="POST">

        <label for="form-label">Nombre de Usuario:</label>
        <input type="text" name="user_login" class="form-control mb-3">

        <label for="form-label">Contraseaña</label>
        <input type="password" name="pass_login" class="form-control mb-3">

        

        <input type="submit" name="send_login" value="Login" class="btn btn-primary">
    </form>
</div>


<?php

if(isset($_POST['send_login'])){
    include_once 'db/db_login.php';
}


?>