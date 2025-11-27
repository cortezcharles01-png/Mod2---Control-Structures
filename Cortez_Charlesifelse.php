<?php
include "Cortez_charles_Header.php";
$items = 0;
if ($items > 0){
    $message = "In Stock";
}else {
    $message = "Out of Stock";
}
?>

<h3>"If Else Example</h3>

<p><?= $message ?></p>
<?php include "Cortez_Charles_footer.php"; ?>


