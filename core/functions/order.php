<?php
function deliveryRedirect(){
	$id = $_SESSION['user_id'];
	$select = (mysql_result(mysql_query("SELECT COUNT(`id`) FROM `address` WHERE `in_progress` = '$id'"), 0) == 1) ? true : false;
	if($select === true){
		
		echo("<script>location.href = 'http://livrey.com/deliver.php';</script>");
	}
	
	
}

function nodeliveryRedirect(){
	$id = $_SESSION['user_id'];
	$select = (mysql_result(mysql_query("SELECT COUNT(`id`) FROM `address` WHERE `in_progress` = '$id'"), 0) == 1) ? true : false;
	if($select === false){
		
		echo("<script>location.href = 'http://livrey.com/orders.php';</script>");
	}
	
	
}

function get_zipcode(){
	$id = $_SESSION['user_id'];
	$get_zipcode = mysql_query("SELECT `zipcode` FROM `users` WHERE `user_id` = $id");
	$row_zipcode = mysql_fetch_array($get_zipcode);
	$zipcode = $row_zipcode['zipcode'];
	return $zipcode;
}
function address() {
	$id = $_SESSION['user_id'];
	$zipcode = get_zipcode();
	$get_address = mysql_query("SELECT * FROM `address` WHERE `zipcode` = $zipcode AND `in_progress` = 1");
	while($row_address = mysql_fetch_array($get_address)) {
		$user_id = $row_address['id'];
		$street = $row_address['street'];
		$s_id = mysql_query("SELECT `store` FROM `users` WHERE `user_id` = '$user_id'");
		while($row = mysql_fetch_array($s_id)){
		$store_id = $row['store'];
		$store_get = mysql_query("SELECT `store_name` FROM `stores` WHERE `store_id` = '$store_id'");
		$store_row = mysql_fetch_array($store_get);
		$store_name = $store_row['store_name'];
		}
		echo "<div style='border-bottom:1px solid gray' class='col-xs-12'><br>
<div class= 'col-xs-4'>
<li>$store_name</li>
</div>
<div class= 'col-xs-4'>
<li>$street</li>
</div>
<div class= 'col-xs-4'>
<li><a href='orders.php?u-id=$user_id'>Accept Delivery</a></li><br>


</div>
</div>";
	}
	if(isset($_GET['u-id'])) {
		$u_id = $_GET['u-id'];
		mysql_query("UPDATE `address` SET `in_progress` = '$id' WHERE `id` = '$u_id'");
		
		echo("<script>location.href = 'http://livrey.com/deliver.php';</script>");
	}
}

function getAddressData() {
	$id = $_SESSION['user_id'];
	
	$get_address_data = mysql_query("SELECT * FROM `address` WHERE `in_progress` = '$id'");
	$address_data = mysql_fetch_array($get_address_data);
	$user_id = $address_data['id'];
	$street = $address_data['street'];
	$zipcode = $address_data['zipcode'];
	$apt = $address_data['apt'];
	$note = $address_data['note'];
	$instructions = $address_data['order_instructions'];
	
	echo "<div class='col-sm-2 col-sm-offset-1'>
<p>$street</p>
</div>

<div class='col-sm-2'>
<p>$zipcode</p>
</div>

<div class='col-sm-2'>
<p>$apt</p>
</div>

<div class='col-sm-2'>
<p>$note</p>
</div>

<div class='col-sm-2'>
<p>$instructions</p>
</div>";
	
}

function getOrder() {
	$id = $_SESSION['user_id'];
	
	$get_address_data = mysql_query("SELECT * FROM `address` WHERE `in_progress` = '$id'");
	$address_data = mysql_fetch_array($get_address_data);
	$user_id = $address_data['id'];
	
	$get_cart = mysql_query("SELECT * FROM `cart` WHERE `ip_add` = '$user_id'");
	while($row_cart = mysql_fetch_array($get_cart)) {
		
		$p_id = $row_cart['p_id'];
		$qty = $row_cart['qty'];
		
		$get_pro = mysql_query("SELECT * FROM `products` WHERE `product_id` = '$p_id'");
		
		while($row_pro = mysql_fetch_array($get_pro)) {
			
			$name = $row_pro['product_title'];
			$price = $row_pro['product_price'];
			$weight = $row_pro['product_desc'];
			$image = $row_pro['product_image'];
			
			echo "<div class='col-sm-12' style='border-bottom: 1px solid gray;'><br>
<div class='col-sm-2 col-sm-offset-3'>
<p><img width='75px' height='75px' src='product_images/$image'></p>
</div>

<div class='col-sm-4'>
<p><strong>$name</strong><br><span style='font-size:9pt;'>$$price &middot; $weight</span></p>
</div>

<div class='col-sm-2'>
<p style='font-size:15px;'><strong>$qty</strong></p>
</div>
</div>";
			
		}
		
	}
	
	
}

function storeName() {
	$id = $_SESSION['user_id'];
	$get_user_id = mysql_query("SELECT `id` FROM address WHERE `in_progress` = '$id'");
	
	$row_id = mysql_fetch_array($get_user_id);
	$user_id = $row_id['id'];
	
	$get_store = mysql_query("SELECT `store` FROM `users` WHERE `user_id` = '$user_id'");
	$row_store = mysql_fetch_array($get_store);
	$store_id = $row_store['store'];
	
	$get_store_name = mysql_query("SELECT `store_name` FROM `stores` WHERE `store_id` = '$store_id'");
	$row_store_name = mysql_fetch_array($get_store_name);
	
	$store = $row_store_name['store_name'];
	
	echo $store;
	
	
}

?>