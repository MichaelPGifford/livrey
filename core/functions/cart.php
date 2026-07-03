<?php


	
	
	
	function getIp(){
		
		$ip = $_SERVER['REMOTE_ADDR'];
		
		if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
			$ip = $_SERVER['HTTP_CLIENT_IP'];
		} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
			$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
		}
		return $ip;
		
	}
	
//---check cart

function cart_check($pro_id){
	
	$id = $_SESSION['user_id'];
	
	$check_pro = "SELECT * FROM `cart` WHERE `ip_add`='$id' AND `p_id` = '$pro_id'";
	
	$run_check = mysql_query($check_pro);
	
	if(mysql_num_rows($run_check) > 0){
		
		return true;
		
	}else{
		
		return false;
		
	}
	
}
	
function cart($minus) {
	
	if(isset($_GET['add_cart'])){
		$id = $_SESSION['user_id'];
		$pro_id = $_GET['add_cart'];
		$check_pro = "SELECT * FROM `cart` WHERE `ip_add`='$id' AND `p_id` = '$pro_id'";
		$product_id = "SELECT * FROM `products` WHERE `product_id` = '$pro_id' ";
		
		
		$pro_check = mysql_query($product_id);
		$run_check = mysql_query($check_pro);
		
		$row_check_pro = mysql_fetch_array($pro_check);
		$cat_id = $row_check_pro['product_cat'];
		$store_id = $row_check_pro['product_store'];
		
		if(mysql_num_rows($run_check) > 0) {
			
			$row = mysql_fetch_array($run_check);
			
			if($minus){
				
				$new_qty = (int)$row['qty'] - 1;
				
			}else{
				
				$new_qty = (int)$row['qty'] + 1;
				
			}
		
			$query = "UPDATE `cart` SET qty=$new_qty WHERE `ip_add`='$id' AND `p_id` = '$pro_id'";
			
			mysql_query($query);
			
		}else{
			$insert_pro = "INSERT INTO `cart` (p_id, ip_add, qty, store) VALUES ('$pro_id', '$id', '1', '$store_id')";
			$run_pro = mysql_query($insert_pro);
			
			//echo "<script>window.open('store.php?cat=$cat_id', '_self')</script>";
		}
		
	}
	
}

function total_items(){
	
	if(isset($_GET['add_cart'])){
		
		$id = $_SESSION['user_id'];
		
		$get_items = "SELECT * FROM `cart` WHERE `ip_add` = '$id'";
		
		$run_items = mysql_query($get_items);
		
		$count_items = mysql_num_rows($run_items);
		
	}
	else{
		
		$id = $_SESSION['user_id'];
		
		$get_items = "SELECT * FROM `cart` WHERE `ip_add` = '$id'";
		
		$run_items = mysql_query($get_items);
		
		$count_items = mysql_num_rows($run_items);
		
	}
	echo $count_items;
	
}

function total_price(){
	$total = 0;
	
	$id = $_SESSION['user_id'];
	
	$sel_price = "SELECT * FROM `cart` WHERE `ip_add` = '$id'";
	
	$run_price = mysql_query($sel_price);
	
	while($p_price=mysql_fetch_array($run_price)) {
		
		$pro_id = $p_price['p_id'];
		$pro_qty = $p_price['qty'];
		
		
		
		
		$pro_price = "SELECT * FROM `products` WHERE `product_id` = '$pro_id'";
		
		$run_pro_price = mysql_query($pro_price);
		
		while($pp_price = mysql_fetch_array($run_pro_price)) {
			
			$price = $pp_price['product_price'];
			
			$total_price = $pro_qty * $price;
			$new_price = array($total_price);
			
			
			
			$values = array_sum($new_price);
			$total += $values * tax();
			$padded = sprintf('%0.2f', $total); // 520 -> 520.00
			
		}
		
	}
	
	echo @$padded;
	
}

function update_cart(){
	
	$total = 0;
	
	$id = $_SESSION['user_id'];
	
	$sel_price = "SELECT * FROM `cart` WHERE `ip_add` = '$id'";
	
	$run_price = mysql_query($sel_price);
	
	$total_qty = 0;
	
	while($p_price=mysql_fetch_array($run_price)) {
		
		$pro_id = $p_price['p_id'];
		$qty = $p_price['qty'];
		
		$total_qty = $total_qty + (int)$qty;
		
		$pro_price = "SELECT * FROM `products` WHERE `product_id` = '$pro_id'";
		
		$run_pro_price = mysql_query($pro_price);
		
	
		while($pp_price = mysql_fetch_array($run_pro_price)) {
			
			$product_id = $pp_price['product_id'];
			$product_title = $pp_price['product_title'];
			$product_image = $pp_price['product_image'];
			$single_price = $pp_price['product_price'];
			$product_desc = $pp_price['product_desc'];
			$padded = sprintf('%0.2f', $single_price);
			$price_qty = $padded * $qty;
			$new_price_qty = sprintf('%0.2f', $price_qty);
			
			
			
			echo "<br><div class='col-xs-12' style='border-bottom:1px solid gray;'>
				<div class='col-xs-1'>
				
				<a id='link_raise' class='raise' data-id='$product_id' data-price='$padded' style='cursor:pointer;'><i style='width:8px; height:8px;' class='glyphicon glyphicon-triangle-top'></i></a><br>
				<span style='font-size:13px;'>&nbsp;<span  id='show-qtd'>$qty</span></span><br>
				<a id='link_lower' class='lower' data-id='$product_id' data-price='$padded' style='cursor: pointer;'><i style='width:8px; height:8px;' class='glyphicon glyphicon-triangle-bottom'></i></a>
				</div>
				
				
				<div class='col-xs-10'>
					<p class='pull-left'>
					<img height='50px' width='50px' src='product_images/$product_image'><p class='pull-left'>
					$product_title<br><span style='font-size:12px;'>$product_desc each</span><p class='pull-right'>$<span class='showprice'>$new_price_qty</span></p></p></p>
					<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
					
				</div>
				<div class='col-xs-1 pull-right'>
					<br>
					<a href='store.php?product_id=$product_id'><i style='font-size:20px;' class='pull-right glyphicon glyphicon-remove'></i></a>
				</div>
				
                
				<br><br><br></div><br>";
			
		}
		
	}
	
	$_SESSION["total_qty"] = $total_qty;
		
}
function deleteProduct() {
	$id = $_SESSION['user_id'];
	if(isset($_GET['product_id'])){
				
				$pp_id = $_GET['product_id'];
				
				$remove_product = "DELETE FROM `db578030583`.`cart` WHERE `cart`.`p_id` = '$pp_id' AND `ip_add` = '$id'";
				$remove_query = mysql_query($remove_product);
				
				
			}
}

function raiseQuantity() {
	$id = $_SESSION['user_id'];
	
	
	if(isset($_GET['qty-raise'])){
	$pp_qty = $_GET['qty-raise'];
	$get_qty = "SELECT * FROM `cart` WHERE `ip_add` = '$id' AND `p_id` = '$pp_qty'";
	$run_qty = mysql_query($get_qty);
	
	$row_qty = mysql_fetch_array($run_qty);
	$qty = $row_qty['qty'];
	$new_qty = $qty + 1;
	$pro_id = $row_qty['p_id'];
				
				
				
				
		$raise_quantity = "UPDATE `db578030583`.`cart` SET `qty` = '$new_qty' WHERE `cart`.`p_id` = '$pp_qty' AND `ip_add` = '$id'";
		$raise_query = mysql_query($raise_quantity);
				
				
			}
	

}

function lowerQuantity() {
	$id = $_SESSION['user_id'];
	
	
	if(isset($_GET['qty-lower'])){
	$pp_qty = $_GET['qty-lower'];
	$get_qty = "SELECT * FROM `cart` WHERE `ip_add` = '$id' AND `p_id` = '$pp_qty'";
	$run_qty = mysql_query($get_qty);
	
	$row_qty = mysql_fetch_array($run_qty);
	$qty = $row_qty['qty'];
	$new_qty = $qty - 1;
	$pro_id = $row_qty['p_id'];
		
	$lower_quantity = "UPDATE `db578030583`.`cart` SET `qty` = '$new_qty' WHERE `cart`.`p_id` = '$pp_qty' AND `ip_add` = '$id'";
	$lower_query = mysql_query($lower_quantity);
	echo "<script>window.open('store.php', '_self')</script>";
	}

}

			$remove_product = "DELETE FROM `db578030583`.`cart` WHERE `cart`.`qty` = 0";
			$remove_product_query = mysql_query($remove_product);
			
function totalQty(){
			$total = 0;
	
	$id = $_SESSION['user_id'];
	
	$sel_price = "SELECT * FROM `cart` WHERE `ip_add` = '$id'";
	
	$run_price = mysql_query($sel_price);
	
	while($p_price=mysql_fetch_array($run_price)) {
		
		$pro_id = $p_price['p_id'];
		$pro_qty = $p_price['qty'];
		
		
		
		
		$pro_price = "SELECT * FROM `products` WHERE `product_id` = '$pro_id'";
		
		$run_pro_price = mysql_query($pro_price);
		
		while($pp_price = mysql_fetch_array($run_pro_price)) {
			
			$price = $pp_price['product_price'];
			
			$total_price = $pro_qty * $price;
			$new_price = array($total_price);
			
			
			
			$values = array_sum($new_price);
			$total += $values;
			$new_total = $total * 1.1975;
			@$tax_total = $total * tax();
			
			$livry_total = $total * 0.10;
			$padded = sprintf('%0.2f', $new_total); // 520 -> 520.00
			$new_padded = sprintf('%0.2f', $tax_total); // 520 -> 520.00
			
		}
		
	}
			if(@$tax_total >= 35){
				echo "<a href='delivery.php' class='btn well well-sm col-xs-10' style='background-color:#60AB59; color:white; float:none;'>Checkout</a>";
			}
			else{
									
				echo "<p><b>Total must be greater than $35 to checkout.</b></p>";
			}
			
			
			
}	

function total_delivery(){
	$total = 0;
	
	$id = $_SESSION['user_id'];
	
	$sel_price = "SELECT * FROM `cart` WHERE `ip_add` = '$id'";
	
	$run_price = mysql_query($sel_price);
	
	while($p_price=mysql_fetch_array($run_price)) {
		
		$pro_id = $p_price['p_id'];
		$pro_qty = $p_price['qty'];
		
		
		
		
		$pro_price = "SELECT * FROM `products` WHERE `product_id` = '$pro_id'";
		
		$run_pro_price = mysql_query($pro_price);
		
		while($pp_price = mysql_fetch_array($run_pro_price)) {
			
			$price = $pp_price['product_price'];
			
			$total_price = $pro_qty * $price;
			$new_price = array($total_price);
			
			
			
			$values = array_sum($new_price);
			$total += $values;
			$new_total = $total * 0.10;
			$padded = sprintf('%0.2f', $new_total); // 520 -> 520.00
			
		}
		
	}
	if($new_total >= 14){
	echo @$padded;
	} else { echo '14.00'; }
}	

function total_final(){
	$total = 0;
	
	$id = $_SESSION['user_id'];
	
	$sel_price = "SELECT * FROM `cart` WHERE `ip_add` = '$id'";
	
	$run_price = mysql_query($sel_price);
	
	while($p_price=mysql_fetch_array($run_price)) {
		
		$pro_id = $p_price['p_id'];
		$pro_qty = $p_price['qty'];
		
		
		
		
		$pro_price = "SELECT * FROM `products` WHERE `product_id` = '$pro_id'";
		
		$run_pro_price = mysql_query($pro_price);
		
		while($pp_price = mysql_fetch_array($run_pro_price)) {
			
			$price = $pp_price['product_price'];
			
			$total_price = $pro_qty * $price;
			$new_price = array($total_price);
			
			
			
			$values = array_sum($new_price);
			$total += $values;
			$new_total = $total * 1.10;
			$cart = $total * tax();
			$cart_total = $new_total + $cart;
			$tax_total = $total * tax();
			$tax_total += 14;
			$livry_total = $total * 0.10;
			$padded = sprintf('%0.2f', $cart_total); // 520 -> 520.00
			$new_padded = sprintf('%0.2f', $tax_total); // 520 -> 520.00
			
		}
		
	}
	if($livry_total >= 14){
	echo @$padded;
	} else{ echo @$new_padded; }
}	

function paypal_delivery(){
	$total = 0;
	
	$id = $_SESSION['user_id'];
	
	$sel_price = "SELECT * FROM `cart` WHERE `ip_add` = '$id'";
	
	$run_price = mysql_query($sel_price);
	if (!$run_price) { // add this check.
    die('Invalid query: ' . mysql_error());
}
	while($p_price=mysql_fetch_array($run_price)) {
		
		$pro_id = $p_price['p_id'];
		$pro_qty = $p_price['qty'];
		
		
		
		
		$pro_price = "SELECT * FROM `products` WHERE `product_id` = '$pro_id'";
		
		$run_pro_price = mysql_query($pro_price);
		if (!$run_pro_price) { // add this check.
    die('Invalid query: ' . mysql_error());
}
		while($pp_price = mysql_fetch_array($run_pro_price)) {
			
			$price = $pp_price['product_price'];
			
			$total_price = $pro_qty * $price;
			$new_price = array($total_price);
			
			
			
			$values = array_sum($new_price);
			$total += $values;
			$new_total = $total * 0.10;
			$padded = sprintf('%0.2f', $new_total); // 520 -> 520.00
			
		}
		
	}
	if($new_total >= 14){
	return $new_total;
	} else { return 14; }
	
	
}	

function paypal_price(){
	$total = 0;
	
	$id = $_SESSION['user_id'];
	
	$sel_price = "SELECT * FROM `cart` WHERE `ip_add` = '$id'";
	
	$run_price = mysql_query($sel_price);
	if (!$run_price) { // add this check.
    die('Invalid query: ' . mysql_error());
}
	while($p_price=mysql_fetch_array($run_price)) {
		
		$pro_id = $p_price['p_id'];
		$pro_qty = $p_price['qty'];
		
		
		
		
		$pro_price = "SELECT * FROM `products` WHERE `product_id` = '$pro_id'";
		
		$run_pro_price = mysql_query($pro_price);
		if (!$run_pro_price) { // add this check.
    die('Invalid query: ' . mysql_error());
}
		while($pp_price = mysql_fetch_array($run_pro_price)) {
			
			$price = $pp_price['product_price'];
			
			$total_price = $pro_qty * $price;
			$new_price = array($total_price);
			
			
			
			$values = array_sum($new_price);
			$total += $values * tax();
			$padded = sprintf('%0.2f', $total); // 520 -> 520.00
			
		}
		
	}
	
	return $total;
	
}

function paypal_send() {
	
	$total = 0;
	
	$id = $_SESSION['user_id'];
	
	$sel_price = "SELECT * FROM `cart` WHERE `ip_add` = '$id'";
	
	$run_price = mysql_query($sel_price);
	if (!$run_price) { // add this check.
    die('Invalid query: ' . mysql_error());
}
	while($p_price=mysql_fetch_array($run_price)) {
		
		$pro_id = $p_price['p_id'];
		$pro_qty = $p_price['qty'];
		
		
		
		
		$pro_price = "SELECT * FROM `products` WHERE `product_id` = '$pro_id'";
		
		$run_pro_price = mysql_query($pro_price);
		if (!$run_pro_price) { // add this check.
    die('Invalid query: ' . mysql_error());
}
		while($pp_price = mysql_fetch_array($run_pro_price)) {
			
			$price = $pp_price['product_price'];
			
			$total_price = $pro_qty * $price;
			$new_price = array($total_price);
			
			
			
			$values = array_sum($new_price);
			$total = $values + $total;
			$check_total = $total * 0.10;
			$livry_total = $total * 0.05;
			$final_total = $total * tax();
			$payout_price = $livry_total + $final_total;
			$constant_total = $final_total + 8;
			$padded = sprintf('%0.2f', $total); // 520 -> 520.00
			
		}
		
	}
	if($check_total >= 14) {
	return $payout_price;
	} else { return $constant_total; }
}

function get_paypal_email() {
	$id = $_SESSION['user_id'];
	$get_id = mysql_query("SELECT `in_progress` FROM `address` WHERE `id` = '$id'");
	$row_id = mysql_fetch_array($get_id);
	$user_id = $row_id['in_progress'];
	
	$get_paypal = mysql_query("SELECT `paypal` FROM `users` WHERE `user_id` = '$user_id'");
	$row_paypal = mysql_fetch_array($get_paypal);
	
	$pay_email = $row_paypal['paypal'];
	return $pay_email;
}

function remove_all() {
	$id = $_SESSION['user_id'];
	mysql_query("DELETE FROM `db578030583`.`address` WHERE `address`.`id` = '$id'");
	mysql_query("DELETE FROM `db578030583`.`cart` WHERE `cart`.`ip_add` = '$id'");
	
}

function change_store() {
	$id = $_SESSION['user_id'];
	$get_store = mysql_query("SELECT `store` FROM `users` WHERE `user_id` = '$id'");
	$row_store = mysql_fetch_array($get_store);
	$store_id = $row_store['store'];
	
	$cart_store = mysql_query("SELECT `store` FROM `cart` WHERE `ip_add` = '$id'");
	$row_cart = mysql_fetch_array($cart_store);
	$store = $row_cart['store'];
	
	if($store != $store_id){
		
		mysql_query("DELETE FROM `db578030583`.`cart` WHERE `cart`.`ip_add` = '$id'");
		
	}
	
}

function delivery_redirect(){
	$total = 0;
	
	$id = $_SESSION['user_id'];
	
	$sel_price = "SELECT * FROM `cart` WHERE `ip_add` = '$id'";
	
	$run_price = mysql_query($sel_price);
	if (!$run_price) { // add this check.
    die('Invalid query: ' . mysql_error());
}
	while($p_price=mysql_fetch_array($run_price)) {
		
		$pro_id = $p_price['p_id'];
		$pro_qty = $p_price['qty'];
		
		
		
		
		$pro_price = "SELECT * FROM `products` WHERE `product_id` = '$pro_id'";
		
		$run_pro_price = mysql_query($pro_price);
		if (!$run_pro_price) { // add this check.
    die('Invalid query: ' . mysql_error());
}
		while($pp_price = mysql_fetch_array($run_pro_price)) {
			
			$price = $pp_price['product_price'];
			
			$total_price = $pro_qty * $price;
			$new_price = array($total_price);
			
			
			
			$values = array_sum($new_price);
			$total += $values * tax();
			$padded = sprintf('%0.2f', $total); // 520 -> 520.00
			
		}
		
	}
	
	if($total < 35){
		
		echo("<script>location.href = 'http://livrey.com/store.php';</script>");
		
	}
	
}
function check_progress() {
	$id = $_SESSION['user_id'];
	
	$get_progress = mysql_query("SELECT `in_progress` FROM `address` WHERE `id` = '$id'");
	$row_progress = mysql_fetch_array($get_progress);
	
	return $row_progress['in_progress'];
}
?>