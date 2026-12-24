<?php
  include_once("templates/header.php");
?>
 <div class="container" id="view-contact-container">
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title"><?= e($contact['name']) ?></h1>
    <p class="bold">Telefone:</p>
    <p><?= e($contact['phone']) ?></p>
    <p class="bold">Observações:</p>
    <p><?= e($contact['observation']) ?></p>
 </div>
<?php
  include_once("templates/footer.php");
?>