<?php
if(isset($_POST['imgName']) === true){
				require "../con/con.php";
	$id = $_POST['imgName'];
	$imgSel = "SELECT * FROM `style` WHERE `id` = '$id'";
	$imgRun = mysql_query($imgSel);
	$imgRow = mysql_fetch_array($imgRun);
	$imgsrc = $imgRow['image'];
	$img = "images/" . $imgsrc;

	echo "$img";
}

?>
