<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>


<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand navbar-dark bg-dark px-3">

        <?php if (isset($_SESSION['user'])) { ?>
            <a class="navbar-brand" href="index.php">Hola <?php echo $_SESSION['user'] ?></a>

        <?php } else { ?>
            <a class="navbar-brand" href="index.php">Hola Invitado</a>
        <?php } ?>

        <?php if (isset($_SESSION['user'])) { ?>

            <?php if (basename($_SERVER['PHP_SELF']) != 'reservar_confirmar.php' & basename($_SERVER['PHP_SELF']) != 'confirmar_pago.php') { ?>

                <div class="navbar-nav">
                    <a class="nav-link" href="reservar.php">Reservar</a>

                    <?php if($_SESSION['rol'] == 'customer'){ ?>
                        <a class="nav-link" href="Misreservas.php">Mis reservas</a>
                    <?php  } ?>

                    <?php if($_SESSION['rol'] == 'admin'){ ?>
                    <a class="nav-link" href="habitaciones.php">Habitaciones</a>
                    <a class="nav-link" href="clientes.php">Clientes</a>
                    <a class="nav-link" href="gestion.php">Gestión</a>
                   
                    <?php } ?>
                </div>
            <?php } ?>
            <div class="navbar-nav ms-auto gap-3">
                <a class="btn btn-primary" href="form/logout.php">Cerrar Sesion</a>
            </div>
        <?php } ?>

        <?php if (!isset($_SESSION['user'])) { ?>
            <div class="navbar-nav ms-auto gap-3">
                <a class="btn btn-primary" href="index?form=register">Register</a>
                <a class="btn btn-primary" href="index?form=login">Login</a>
            </div>
        <?php } ?>
    </nav>


    <?php if (isset($_SESSION['user'])) { ?>

        <?php if (basename($_SERVER['PHP_SELF']) != 'reservar_confirmar.php' & basename($_SERVER['PHP_SELF']) != 'confirmar_pago.php'  & basename($_SERVER['PHP_SELF']) != 'editar_habitacion.php' & basename($_SERVER['PHP_SELF']) != 'pago_ok.php' & basename($_SERVER['PHP_SELF']) != 'reservar.php' & basename($_SERVER['PHP_SELF']) != 'Misreservas.php'  & basename($_SERVER['PHP_SELF']) != 'habitaciones.php' & basename($_SERVER['PHP_SELF']) != 'clientes.php' & basename($_SERVER['PHP_SELF']) != 'editar_customer.php')  { ?>
            <header class="bg-primary text-white text-center py-3">
                <h1>Bienvenido a mi Hotel Estimado <?php echo $_SESSION['user']; ?></h1>
                <p class="lead">Reserva tu habitación en Menorca</p>
            </header>
            <img src="img/fondo.jpg" alt="Foto del hotel" class="img-fluid w-100"
                style="height: 500px; object-fit: cover; object-position: top;">
        <?php } ?>

    <?php } ?>