<?php
include "Cortez_charles_Header.php";
$best_sellers = ['Max', 'Mentos' ,'V-fresh', 'Frutos' ];
   
?>

<h3>"For each"</h3>
<ul>
<?php
foreach($best_sellers as $candy){
    echo "<li>$candy</li>";
}
?>

</ul>

<?php include "Cortez_Charles_footer.php"; ?>