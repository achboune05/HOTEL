<?php
session_start();
include_once $_SERVER['DOCUMENT_ROOT'] . '/student010/hotel/db/config/conn.php';
include 'templates/css.php';

if (isset($_SESSION['user'])) {
    include 'templates/header.php';


?>

    <!DOCTYPE html>
    <html>

    <!-- temporal -->




    <!-- temporal !!  -->



    <div class="container text-center my-5">

        <a href="reservar.php" class="btn btn-primary">Reservar</a>
        <a href="habitaciones.php" class="btn btn-primary">Habitaciones</a>
        <a href="gestion.php" class="btn btn-primary">Gestion</a>
        <?php if (isset($_SESSION['user'])) { ?>
            <p>Hola <?php echo $_SESSION['user']; ?></p>
        <?php } else { ?>
            <p><?php echo 'HOLA visitante' ?></p>
        <?php } ?>

    </div>




    <?php include 'templates/footer.php'; ?>

    </html>


<?php

} else {
    include 'form/form_register.php';
    include 'form/form_login.php';
}

?>


<!-- //1. recoge los datos del from 
//2. Comprobar si la habitacion esta libxml_get_errors
//3. si esta libre, guardamos la reserva 
//4. mostrar mensaje -->





<!-- 
$people = ['ayoud', 'leiner','david'];
$peopleTwo = ['luc', 'marc','pack'];

$people[0]= 'suc';
$people[]= 'enrique';
array_push($people,40000);


print_r($people);

echo count($people);


$peopleThere= array_merge($people,$peopleTwo);
print_r($peopleThere);


$ninjasOne= ['ayoub' => 'black', 'leiner' =>'mario', 'luigi' => 'brown'];
echo $ninjasOne['leiner'];
print_r($ninjasOne);

$ninjasTwo= array('marci' => 'laca', 'baca' =>'juego');
$ninjasTwo['toad']= 'pink';
print_r($ninjasTwo);

echo count($ninjasOne);

$blogs = [
        ['mario party','mario','lorem',30],
        ['mario kart', 'toad', 'lorem',25],
        ['zelda', 'link', 'lorem',50]
    ]


//prit key value array dimensional


echo count($blogs);

$blogs[]= ['title' => 'castleparty','author' => 'peach', 'content' => 'lorem', 'likes' => 25];

print_r($blogs);

    print_r($blogs[1][0]);


$pooped = array_pop ($blogs);

print_r($pooped);
?>


// exmaen numero asociativos ambos indexar etc examen arrays -->