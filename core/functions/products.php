<?php

function store_id() {
	$id = $_SESSION['user_id'];
	
	
	$get_zipcode = "SELECT * FROM `users` WHERE `user_id` = '$id'";
	$run_zipcode = mysql_query($get_zipcode);
	
	while($row_zipcode=mysql_fetch_array($run_zipcode)){
		
		$zipcode = $row_zipcode['zipcode'];
		$store_id = $row_zipcode['store'];
		if($zipcode >= 37010 && $zipcode <= 38589){
			$zipcode = 37218;
		}
	}
		return $store_id;
	}
	
function getCatName() {
	if(isset($_GET['cat']))
	$cat_id = $_GET['cat'];	
	$get_cat_name = "SELECT `cat_title` FROM `categories` WHERE `cat_id` = '$cat_id'";
	
	$run_cat_name = mysql_query($get_cat_name);
	
	$row_cat_name = mysql_fetch_array($run_cat_name);
	$cat_title = $row_cat_name['cat_title'];
	echo $cat_title;
}

function searchPro(){
	$store = store_id();
	if(isset($_GET['search'])){
	
	$search_query = $_GET['user_query'];
	
	$get_pro = "SELECT * FROM `products` WHERE `product_keywords` like '%$search_query%' AND `product_store` = '$store'";
	
	$run_pro = mysql_query($get_pro);
	
	while($row_pro=mysql_fetch_array($run_pro)){
		
		$pro_id = $row_pro['product_id'];
		$pro_cat = $row_pro['product_cat'];
		$pro_title = $row_pro['product_title'];
		$pro_price = $row_pro['product_price'];
		$pro_image = $row_pro['product_image'];
		$pro_weight = $row_pro['product_desc'];
		
		$disabled = (cart_check($pro_id)) ? "disabled" : "";
		
		echo "<li style='margin-bottom:20px;' class= 'col-md-2 col-sm-4 col-xs-6'>
<div style='border:1px solid gray; border-radius:2px;background-color:white; padding-top:.5em;'>
<div class='row text-center'>
<img width='80%' height='190em' src='product_images/$pro_image' style='vertical-align:center;'>
</div>
<div style='height:70px;' class='container col-xs-12'>
<p><strong>$pro_title</strong><br><span style='font-size:9pt;'>$$pro_price &middot; $pro_weight</span></p>

</div>
<div>

<a href='javascript:void(0)' data-p_id='$pro_id' class='button btn well well-sm col-xs-offset-7 add_item ".$disabled."' style='background-color:#60AB59; color:white;'>ADD +</a>

</div>
</div>
</li>";
		
		
	}
}
}

function getPro(){
	if(!isset($_GET['cat'])){

	$store = store_id();
	$get_pro = "SELECT * FROM `products` WHERE `product_store` = '$store' ORDER BY RAND() LIMIT 0, 6";
	
	$run_pro = mysql_query($get_pro);
	
	while($row_pro=mysql_fetch_array($run_pro)){
		
		$pro_id = $row_pro['product_id'];
		$pro_cat = $row_pro['product_cat'];
		$pro_title = $row_pro['product_title'];
		$pro_price = $row_pro['product_price'];
		$pro_image = $row_pro['product_image'];
		$pro_weight = $row_pro['product_desc'];
		
		$disabled = (cart_check($pro_id)) ? "disabled" : "";
		
		echo "<li style='margin-bottom:20px;' class= 'col-md-2 col-sm-4 col-xs-6'>
<div style='border:1px solid gray; border-radius:2px;background-color:white; padding-top:.5em;'>
<div class='row text-center'>
<img width='80%' height='190em' src='product_images/$pro_image' style='vertical-align:center;'>
</div>
<div style='height:70px;' class='container col-xs-12'>
<p><strong>$pro_title</strong><br><span style='font-size:9pt;'>$$pro_price &middot; $pro_weight</span></p>

</div>
<div style=''>

<a href='javascript:void(0)' data-p_id='$pro_id' class='button btn well well-sm col-xs-offset-7 add_item ".$disabled."' style='background-color:#60AB59; color:white;'>ADD +</a>

</div>
</div>
</li>";
		
		
	}
}
}


function getCatPro(){
	if(isset($_GET['cat'])){
		$store = store_id();
		$cat_id= $_GET['cat'];

	
	$get_cat_pro = "SELECT * FROM `products` WHERE `product_cat` = '$cat_id' AND `product_store` = '$store'";
	
	$run_cat_pro = mysql_query($get_cat_pro);
	
	while($row_cat_pro=mysql_fetch_array($run_cat_pro)){
		
		$pro_id = $row_cat_pro['product_id'];
		$pro_cat = $row_cat_pro['product_cat'];
		$pro_title = $row_cat_pro['product_title'];
		$pro_price = $row_cat_pro['product_price'];
		$pro_image = $row_cat_pro['product_image'];
		$pro_weight = $row_cat_pro['product_desc'];
		
		$disabled = (cart_check($pro_id)) ? "disabled" : "";
		
		echo "<li style='margin-bottom:20px;' class= 'col-md-2 col-sm-4 col-xs-6'>
<div style='border:1px solid gray; border-radius:2px;background-color:white; padding-top:.5em;'>
<div class='row text-center'>
<img width='80%' height='190em' src='product_images/$pro_image' style='vertical-align:center;'>
</div>
<div style='height:70px;' class='container col-xs-12'>
<p><strong>$pro_title</strong><br><span style='font-size:9pt;'>$$pro_price &middot; $pro_weight</span></p>

</div>
<div>

<a href='javascript:void(0)' data-p_id='$pro_id' class='button btn well well-sm col-xs-offset-7 add_item ".$disabled."' style='background-color:#60AB59; color:white;'>ADD +</a>

</div>
</div>
</li>";
		
		
	}
}
}

function getProduce(){
	if(!isset($_GET['cat'])){
	$store = store_id();
	$get_produce = "SELECT * FROM `products` WHERE `product_cat` = 1 AND `product_store` = '$store' ORDER BY RAND() LIMIT 0, 6";
	
	$run_produce = mysql_query($get_produce);
	
	while($row_produce=mysql_fetch_array($run_produce)){
		
		$pro_id = $row_produce['product_id'];
		$pro_cat = $row_produce['product_cat'];
		$pro_title = $row_produce['product_title'];
		$pro_price = $row_produce['product_price'];
		$pro_image = $row_produce['product_image'];
		$pro_weight = $row_produce['product_desc'];
		
		$disabled = (cart_check($pro_id)) ? "disabled" : "";
		
		echo "<li style='margin-bottom:20px;' class= 'col-md-2 col-sm-4 col-xs-6'>
<div style='border:1px solid gray; border-radius:2px;background-color:white; padding-top:.5em;'>
<div class='row text-center'>
<img width='80%' height='190em' src='product_images/$pro_image' style='vertical-align:center;'>
</div>
<div style='height:70px;' class='container col-xs-12'>
<p><strong>$pro_title</strong><br><span style='font-size:9pt;'>$$pro_price &middot; $pro_weight</span></p>

</div>
<div>

<a href='javascript:void(0)' data-p_id='$pro_id' class='button btn well well-sm col-xs-offset-7 add_item ".$disabled."' style='background-color:#60AB59; color:white;'>ADD +</a>

</div>
</div>
</li>";
		
		
	}
}
}

function getMeat_Seafood(){
	
	if(!isset($_GET['cat'])){
	$store = store_id();
	$get_Meat_Seafood = "SELECT * FROM `products` WHERE `product_cat` = 2 AND `product_store` = '$store' ORDER BY RAND() LIMIT 0, 6";
	
	$run_Meat_Seafood = mysql_query($get_Meat_Seafood);
	
	while($row_Meat_Seafood=mysql_fetch_array($run_Meat_Seafood)){
		
		$pro_id = $row_Meat_Seafood['product_id'];
		$pro_cat = $row_Meat_Seafood['product_cat'];
		$pro_title = $row_Meat_Seafood['product_title'];
		$pro_price = $row_Meat_Seafood['product_price'];
		$pro_image = $row_Meat_Seafood['product_image'];
		$pro_weight = $row_Meat_Seafood['product_desc'];
		
		$disabled = (cart_check($pro_id)) ? "disabled" : "";
		
		echo "<li style='margin-bottom:20px;' class= 'col-md-2 col-sm-4 col-xs-6'>
<div style='border:1px solid gray; border-radius:2px;background-color:white; padding-top:.5em;'>
<div class='row text-center'>
<img width='80%' height='190em' src='product_images/$pro_image' style='vertical-align:center;'>
</div>
<div style='height:70px;' class='container col-xs-12'>
<p><strong>$pro_title</strong><br><span style='font-size:9pt;'>$$pro_price &middot; $pro_weight</span></p>

</div>
<div>

<a href='javascript:void(0)' data-p_id='$pro_id' class='button btn well well-sm col-xs-offset-7 add_item ".$disabled."' style='background-color:#60AB59; color:white;'>ADD +</a>

</div>
</div>
</li>";
		
		
	}
}
}

function getDeli(){
	if(!isset($_GET['cat'])){
	$store = store_id();
	$get_Deli = "SELECT * FROM `products` WHERE `product_cat` = 3 AND `product_store` = '$store' ORDER BY RAND() LIMIT 0, 6";
	
	$run_Deli = mysql_query($get_Deli);
	
	while($row_Deli=mysql_fetch_array($run_Deli)){
		
		$pro_id = $row_Deli['product_id'];
		$pro_cat = $row_Deli['product_cat'];
		$pro_title = $row_Deli['product_title'];
		$pro_price = $row_Deli['product_price'];
		$pro_image = $row_Deli['product_image'];
		$pro_weight = $row_Deli['product_desc'];
		
		$disabled = (cart_check($pro_id)) ? "disabled" : "";
		
		echo "<li style='margin-bottom:20px;' class= 'col-md-2 col-sm-4 col-xs-6'>
<div style='border:1px solid gray; border-radius:2px;background-color:white; padding-top:.5em;'>
<div class='row text-center'>
<img width='80%' height='190em' src='product_images/$pro_image' style='vertical-align:center;'>
</div>
<div style='height:70px;' class='container col-xs-12'>
<p><strong>$pro_title</strong><br><span style='font-size:9pt;'>$$pro_price &middot; $pro_weight</span></p>

</div>
<div>

<a href='javascript:void(0)' data-p_id='$pro_id' class='button btn well well-sm col-xs-offset-7 add_item ".$disabled."' style='background-color:#60AB59; color:white;'>ADD +</a>

</div>
</div>
</li>";
		
		
	}
}
}

function getBakery(){
	if(!isset($_GET['cat'])){
	$store = store_id();
	$get_Bakery = "SELECT * FROM `products` WHERE `product_cat` = 4 AND `product_store` = '$store' ORDER BY RAND() LIMIT 0, 6";
	
	$run_Bakery = mysql_query($get_Bakery);
	
	while($row_Bakery=mysql_fetch_array($run_Bakery)){
		
		$pro_id = $row_Bakery['product_id'];
		$pro_cat = $row_Bakery['product_cat'];
		$pro_title = $row_Bakery['product_title'];
		$pro_price = $row_Bakery['product_price'];
		$pro_image = $row_Bakery['product_image'];
		$pro_weight = $row_Bakery['product_desc'];
		
		$disabled = (cart_check($pro_id)) ? "disabled" : "";
		
		echo "<li style='margin-bottom:20px;' class= 'col-md-2 col-sm-4 col-xs-6'>
<div style='border:1px solid gray; border-radius:2px;background-color:white; padding-top:.5em;'>
<div class='row text-center'>
<img width='80%' height='190em' src='product_images/$pro_image' style='vertical-align:center;'>
</div>
<div style='height:70px;' class='container col-xs-12'>
<p><strong>$pro_title</strong><br><span style='font-size:9pt;'>$$pro_price &middot; $pro_weight</span></p>

</div>
<div>

<a href='javascript:void(0)' data-p_id='$pro_id' class='button btn well well-sm col-xs-offset-7 add_item ".$disabled."' style='background-color:#60AB59; color:white;'>ADD +</a>

</div>
</div>
</li>";
		
		
	}
}
}

function getDairy(){
	if(!isset($_GET['cat'])){
	$store = store_id();
	$get_Dairy = "SELECT * FROM `products` WHERE `product_cat` = 5 AND `product_store` = '$store' ORDER BY RAND() LIMIT 0, 6";
	
	$run_Dairy = mysql_query($get_Dairy);
	
	while($row_Dairy=mysql_fetch_array($run_Dairy)){
		
		$pro_id = $row_Dairy['product_id'];
		$pro_cat = $row_Dairy['product_cat'];
		$pro_title = $row_Dairy['product_title'];
		$pro_price = $row_Dairy['product_price'];
		$pro_image = $row_Dairy['product_image'];
		$pro_weight = $row_Dairy['product_desc'];
		
		$disabled = (cart_check($pro_id)) ? "disabled" : "";
		
		echo "<li style='margin-bottom:20px;' class= 'col-md-2 col-sm-4 col-xs-6'>
<div style='border:1px solid gray; border-radius:2px;background-color:white; padding-top:.5em;'>
<div class='row text-center'>
<img width='80%' height='190em' src='product_images/$pro_image' style='vertical-align:center;'>
</div>
<div style='height:70px;' class='container col-xs-12'>
<p><strong>$pro_title</strong><br><span style='font-size:9pt;'>$$pro_price &middot; $pro_weight</span></p>

</div>
<div>

<a href='javascript:void(0)' data-p_id='$pro_id' class='button btn well well-sm col-xs-offset-7 add_item ".$disabled."' style='background-color:#60AB59; color:white;'>ADD +</a>

</div>
</div>
</li>";
		
		
	}
}
}

function getCans(){
	if(!isset($_GET['cat'])){
	$store = store_id();
	$get_Cans = "SELECT * FROM `products` WHERE `product_cat` = 6 AND `product_store` = '$store' ORDER BY RAND() LIMIT 0, 6";
	
	$run_Cans = mysql_query($get_Cans);
	
	while($row_Cans=mysql_fetch_array($run_Cans)){
		
		$pro_id = $row_Cans['product_id'];
		$pro_cat = $row_Cans['product_cat'];
		$pro_title = $row_Cans['product_title'];
		$pro_price = $row_Cans['product_price'];
		$pro_image = $row_Cans['product_image'];
		$pro_weight = $row_Cans['product_desc'];
		
		$disabled = (cart_check($pro_id)) ? "disabled" : "";
		
		echo "<li style='margin-bottom:20px;' class= 'col-md-2 col-sm-4 col-xs-6'>
<div style='border:1px solid gray; border-radius:2px;background-color:white; padding-top:.5em;'>
<div class='row text-center'>
<img width='80%' height='190em' src='product_images/$pro_image' style='vertical-align:center;'>
</div>
<div style='height:70px;' class='container col-xs-12'>
<p><strong>$pro_title</strong><br><span style='font-size:9pt;'>$$pro_price &middot; $pro_weight</span></p>

</div>
<div>

<a href='javascript:void(0)' data-p_id='$pro_id' class='button btn well well-sm col-xs-offset-7 add_item ".$disabled."' style='background-color:#60AB59; color:white;'>ADD +</a>

</div>
</div>
</li>";
		
		
	}
}
}

function getPasta(){
	if(!isset($_GET['cat'])){
	$store = store_id();
	$get_Pasta = "SELECT * FROM `products` WHERE `product_cat` = 7 AND `product_store` = '$store' ORDER BY RAND() LIMIT 0, 6";
	
	$run_Pasta = mysql_query($get_Pasta);
	
	while($row_Pasta=mysql_fetch_array($run_Pasta)){
		
		$pro_id = $row_Pasta['product_id'];
		$pro_cat = $row_Pasta['product_cat'];
		$pro_title = $row_Pasta['product_title'];
		$pro_price = $row_Pasta['product_price'];
		$pro_image = $row_Pasta['product_image'];
		$pro_weight = $row_Pasta['product_desc'];
		
		$disabled = (cart_check($pro_id)) ? "disabled" : "";
		
		echo "<li style='margin-bottom:20px;' class= 'col-md-2 col-sm-4 col-xs-6'>
<div style='border:1px solid gray; border-radius:2px;background-color:white; padding-top:.5em;'>
<div class='row text-center'>
<img width='80%' height='190em' src='product_images/$pro_image' style='vertical-align:center;'>
</div>
<div style='height:70px;' class='container col-xs-12'>
<p><strong>$pro_title</strong><br><span style='font-size:9pt;'>$$pro_price &middot; $pro_weight</span></p>

</div>
<div>

<a href='javascript:void(0)' data-p_id='$pro_id' class='button btn well well-sm col-xs-offset-7 add_item ".$disabled."' style='background-color:#60AB59; color:white;'>ADD +</a>

</div>
</div>
</li>";
		
		
	}
}
}

function getBaking(){
	if(!isset($_GET['cat'])){
	$store = store_id();
	$get_Baking = "SELECT * FROM `products` WHERE `product_cat` = 8 AND `product_store` = '$store' ORDER BY RAND() LIMIT 0, 6";
	
	$run_Baking = mysql_query($get_Baking);
	
	while($row_Baking=mysql_fetch_array($run_Baking)){
		
		$pro_id = $row_Baking['product_id'];
		$pro_cat = $row_Baking['product_cat'];
		$pro_title = $row_Baking['product_title'];
		$pro_price = $row_Baking['product_price'];
		$pro_image = $row_Baking['product_image'];
		$pro_weight = $row_Baking['product_desc'];
		
		$disabled = (cart_check($pro_id)) ? "disabled" : "";
		
		echo "<li style='margin-bottom:20px;' class= 'col-md-2 col-sm-4 col-xs-6'>
<div style='border:1px solid gray; border-radius:2px;background-color:white; padding-top:.5em;'>
<div class='row text-center'>
<img width='80%' height='190em' src='product_images/$pro_image' style='vertical-align:center;'>
</div>
<div style='height:70px;' class='container col-xs-12'>
<p><strong>$pro_title</strong><br><span style='font-size:9pt;'>$$pro_price &middot; $pro_weight</span></p>

</div>
<div>

<a href='javascript:void(0)' data-p_id='$pro_id' class='button btn well well-sm col-xs-offset-7 add_item ".$disabled."' style='background-color:#60AB59; color:white;'>ADD +</a>

</div>
</div>
</li>";
		
		
	}
}
}

	
?>