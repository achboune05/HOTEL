


<div class="container my-4" style="max-width: 600px;">
    <h1 class="mt-5 mb3">Registrarse</h1>

    <form action="" method="POST">

        <label for="form-label">Nombre de Usuario:</label>
        <input type="text" name="user" class="form-control mb-3">

        <label for="form-label">Contraseaña</label>
        <input type="password" name="pass" class="form-control mb-3">


        <label class="form-label">Nombre:</label>
        <input type="text" name="name" class="form-control mb-3">

        <label class="form-label">Apellido:</label>
        <input type="text" name="last_name" class="form-control mb-3">

        <label class="from-label">Email:</label>
        <input type="email" name="email" class="form-control mb-3">

        <label class="form-label">Número Móvil:</label>
        <input type="text" name="phone" class="form-control mb-3">

        <label class="form-label">Cuidad:</label>
        <input type="text" name="city" class="form-control mb-3">

        <label for="form-label">Número de Identificación:</label>
        <input type="text" name="dni" class="form-control mb-3">

        <input type="submit" name="send" value="Registrar" class="btn btn-primary">


    </form>
</div>

<?php
if (isset($_POST['send'])) {
    include 'db/db_register.php';
}


?>