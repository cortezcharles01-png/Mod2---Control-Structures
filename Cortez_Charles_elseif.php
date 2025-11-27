<?php
include "Cortez_charles_Header.php";
$rating =4;
if ($rating ==5){
    $message = "Excellent Service";
}else if( $rating ==4){
    $message = "Very Good Service";

}else if( $rating ==3){
    $message = "Good Service";
}
else{
    $message = "Needs Improvement";
}
   
?>

<h3>"else if Example"</h3>

<p><?= $message ?></p>
<?php include "Cortez_Charles_footer.php"; ?>


