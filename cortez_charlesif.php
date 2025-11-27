<?php include "Cortez_charles_Header.php"; ?>
<?php
$stock = 10;
if ($stock > 0){
    $message = "In Stock";
}
?>

<h3>If statement Example</h3>

<p><?= $message ?></p>
<?php include "Cortez_Charles_footer.php"; ?>

