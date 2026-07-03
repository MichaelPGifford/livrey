<?php
if(isset($_POST['gName']) === true){
require "../con/con.php";

$id = $_POST['gName'];

$nameSel = "SELECT * FROM `style` WHERE `id` = '$id'";
$nameRun = mysql_query($nameSel);
$nameRow = mysql_fetch_array($nameRun);

$name = $nameRow['name'];

echo "$name";

}
?>
