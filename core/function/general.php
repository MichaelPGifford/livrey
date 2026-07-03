<?php
function getDoors(){
$styleSelect = "SELECT * FROM `style`";
$styleRun = mysql_query($styleSelect);

while($styleRow= mysql_fetch_array($styleRun)){
	$name = $styleRow['name'];
	$imageName = $styleRow['image'];
	$image = "images/". $imageName;
	$id = $styleRow['id'];
	echo "
	<li style='margin-right:-30%;'>
		<img style='width:50%;' data-id='$id' class='child' src='images/$imageName'>
		
	</li>
			";
}

}


?>
