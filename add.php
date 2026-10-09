
<?php
    if(isset($_POST['submit'])){
        echo $_POST['email'];
    }

?>

<!DOCTYPE html>
<html>

<?php include('templates/header.php'); ?>

<section class="container grey-text">
    <h4 class="center">Add Pizza</h4>
    <form action="add.php" class="white" method="GET">
        <label for="email">Tu email:</label>
        <input type="text" id="email" name="email">

        <div class="center">
            <input type="submit" value="submit" name="submit" class="btn brand">
        </div>
    </form>
</section>

<?php include('templates/footer.php'); ?>

</html>