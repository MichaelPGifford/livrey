<?php
if(isset($_POST['name']) === true){
	require "../con/con.php";
	$id = $_POST['name'];
	$descSel = "SELECT * FROM `style` WHERE `id` = '$id'";
	$descRun = mysql_query($descSel);

	$descRow = mysql_fetch_array($descRun);

	$description = $descRow['description'];
	$gName = $descRow['name'];

	echo "$description";	

}

?>
