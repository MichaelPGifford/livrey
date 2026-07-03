<?php

	function updateCategory() {
	
	$get_cats = "SELECT * FROM `categories` WHERE `type` = 0";
	
	$run_cats = mysql_query($get_cats);
	
	
	while ($row_cats=mysql_fetch_array($run_cats)) {

	$cat_id = $row_cats['cat_id'];
	$cat_title = $row_cats['cat_title'];
	
	return "<option value= '$cat_id'><a href='#'>$cat_title</a></option>";
	}
	
}
	function all_products(){
		
		$productq = "SELECT * FROM `products` WHERE `product_cat` = 0 OR `product_store` = 0";
		$getProducts = mysql_query($productq);
		$cat = updateCategory();
		
		$array_cat = array($cat);
		while($rowProducts = mysql_fetch_array($getProducts)){
			
			$title = $rowProducts['product_title'];
			$product_id = $rowProducts['product_id'];
			
			echo "
			<form action='' method= 'post' enctype='multipart/form-data'>
				<div class='container'>
				<input type='hidden' name='id' value='$product_id'/>
		<div class='col-xs-2'>
		<input type='text' name='title' value='$title'/>
		</div>
		
		<div class='col-xs-2'>
			<select name='product_cat'>
					<option>Select a Category</option>
					<option value= '1'><a href='#'>Produce</a></option>
					<option value= '2'><a href='#'>Meat & Seafood</a></option>
					<option value= '3'><a href='#'>Deli</a></option>
					<option value= '4'><a href='#'>Bakery</a></option>
					<option value= '5'><a href='#'>Dairy & Eggs</a></option>
					<option value= '6'><a href='#'>Canned Goods</a></option>
					<option value= '7'><a href='#'>Dry Goods & Pasta</a></option>
					<option value= '8'><a href='#'>Baking Needs</a></option>
					<option value= '9'><a href='#'>International</a></option>
					<option value= '10'><a href='#'>Drinks</a></option>
					<option value= '11'><a href='#'>Breakfast</a></option>
					<option value= '12'><a href='#'>Snacks</a></option>
					
					<option value= '13'><a href='#'>Frozen</a></option>
					<option value= '14'><a href='#'>Personal Care</a></option>
					<option value= '15'><a href='#'>Babies</a></option>
					<option value= '16'><a href='#'>Pets</a></option>
					<option value= '17'><a href='#'>Household</a></option>
					
			</select>
		</div>
		<div class='col-xs-2'>
		<input type='file' name='product_image' />
		</div>
		<div class='col-xs-2'>
		<input type='submit' name='insert_post' value='Submit Product' />
		</div>
	</div>
	</form>
			";
			
		}
	}
	
	
	
	if(isset($_POST['insert_post'])){
		
		$id = $_POST['id'];
		$product_cat = $_POST['product_cat'];
		$post_title = $_POST['title'];
		$product_image = $_FILES['product_image']['name'];
		$product_image_tmp = $_FILES['product_image'] ['tmp_name'];
		
		move_uploaded_file($product_image_tmp,"product_images/$product_image");
		
		$update = "UPDATE `products` SET `product_cat`='$product_cat',`product_image`='$product_image',`product_keywords`='$post_title',`product_store`='1' WHERE `product_id` = '$id'";
		mysql_query($update);
		
	}
	
?>	