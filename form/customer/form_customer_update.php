<h1 class="mt-5 mb-3">Actualizar cliente</h1>

<form action="" method="POST">

   <label class="form-label">ID del cliente:</label>
   <input type="number" name="customer_id" class="form-control mb-3">

   <input type="submit" name="send_update" class="btn btn-primary mb-3 d-block">

   <?php
   if (isset($_POST['send_update']) || isset($_POST['update'])) {

      include 'db/customer/db_customer_update.php';
   ?>
      <input type="hidden" name="customer_id" value="<?php echo htmlspecialchars($customer_id); ?>">
      <label class="form-label">Name:</label>
      <input type="text" name="nameN" class="form-control mb-3" placeholder="<?php echo htmlspecialchars($name); ?>">
     
      <label class="form-label">Appellido:</label>
      <input type="text" name="last_nameN" class="form-control mb-3" placeholder="<?php echo htmlspecialchars($last_name); ?>">
      <label class="form-label">Email:</label>
      <input type="text" name="emailN" class="form-control mb-3" placeholder="<?php echo htmlspecialchars($email); ?>">
      <?php if(isset($error_email)){alert($error_email);} ?>




      <label class="form-label">Teléfono:</label>
      <input type="tel" name="phoneN" class="form-control mb-3" placeholder="<?php echo htmlspecialchars($phone); ?>">
      <label class="form-label">Ciudad:</label>
      <input type="text" name="cityN" class="form-control mb-3" placeholder="<?php echo htmlspecialchars($city); ?>">
      <label class="form-label">Dni:</label>
      <input type="text" name="dniN" class="form-control mb-3" placeholder="<?php echo htmlspecialchars($dni); ?>">
      <input type="submit" name="update" value="Actualizar" class="btn btn-success">

   <?php 
   }
   ?>

  

</form>