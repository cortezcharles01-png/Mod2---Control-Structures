<?php
include "Cortez_charles_Header.php";
$flavor = "Strawberry";
switch($flavor){
    case "Chocolate":
        $message = "You selected Chocolate flavor.";
        break;
    case "cookies and cream":
        $message = "You selected Vanilla flavor.";
        break;
    case "Strawberry":
        $message = "You selected Strawberry flavor.";
        break;
    default:
        $message = "Flavor not available.";
        break;
}
   
?>

<p><?= $message ?></p>
<?php include "Cortez_Charles_footer.php"; ?>

</body>
</html>
