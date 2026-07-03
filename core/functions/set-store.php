<?php
function getZip(){
	$id = $_SESSION['user_id'];
	$select_zipcode = mysql_query("SELECT `zipcode` FROM `users` WHERE `user_id` = '$id'");
	$row_zipcode = mysql_fetch_array($select_zipcode);
	$z_code = $row_zipcode['zipcode'];
	
	echo $z_code;
}

function setStore() {
	$id = $_SESSION['user_id'];
	if(isset($_GET['store_id'])){
		
		$storeid = $_GET['store_id'];
		mysql_query("UPDATE `users` SET `store` = '$storeid' WHERE `user_id` = '$id'");
		echo("<script>location.href = 'http://livrey.com/store.php';</script>");
		
	} else{
	
	$get_zipcode = "SELECT * FROM `users` WHERE `user_id` = '$id'";
	$run_zipcode = mysql_query($get_zipcode);
	
	while($row_zipcode=mysql_fetch_array($run_zipcode)){
		
		$zipcode = $row_zipcode['zipcode'];
		if($zipcode >= 37010 && $zipcode <= 38589){
			$zipcode = 37218;
		}
		
		$get_store = "SELECT * FROM `stores` WHERE `zipcode` = '$zipcode'";
		$run_store = mysql_query($get_store);
		
		while($row_store = mysql_fetch_array($run_store)) {
			
			$store_image = $row_store['store_image'];
			$store_id = $row_store['store_id'];
			
			echo "<li class= 'col-xs-4'>
<div style='border:1px solid gray; border-radius:2px;background-color:white; padding-top:.5em;'>
<div class='row text-center'>
<a href='pick-store.php?store_id=$store_id'><img width='80%' height='150em' src='images/$store_image' style='vertical-align:center;'></a>
</div>


</div>
</li>";
			
		}
		
	}
	}
}

function getStoreName() {
	
	$id = $_SESSION['user_id'];
	
	$get_store = "SELECT * FROM `users` WHERE `user_id` = '$id'";
	$run_store = mysql_query($get_store);
	
	while($row_store = mysql_fetch_array($run_store)) {
		
		$store_id = $row_store['store'];
		
		$get_store_name = "SELECT * FROM `stores` WHERE `store_id` = '$store_id'";
		$run_store_name = mysql_query($get_store_name);
		
		while($row_store_name = mysql_fetch_array($run_store_name)) {
			
			echo $row_store_name['store_name'];
			
			
		}
		
	}
	
}


?>