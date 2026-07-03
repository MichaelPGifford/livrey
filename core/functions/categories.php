<?php

function getCats() {
	
	$get_cats = "SELECT * FROM `categories` WHERE `type` = 0";
	
	$run_cats = mysql_query($get_cats);
	
	
	while ($row_cats=mysql_fetch_array($run_cats)) {

	$cat_id = $row_cats['cat_id'];
	$cat_title = $row_cats['cat_title'];
	
	echo "<li><a href='store.php?cat=$cat_id'>$cat_title</a></li>";
	}
	
}

function getCategory() {
	
	$get_cats = "SELECT * FROM `categories` WHERE `type` = 0";
	
	$run_cats = mysql_query($get_cats);
	
	
	while ($row_cats=mysql_fetch_array($run_cats)) {

	$cat_id = $row_cats['cat_id'];
	$cat_title = $row_cats['cat_title'];
	
	echo "<option value= '$cat_id'><a href='#'>$cat_title</a></option>";
	}
	
}

function getStore() {
	
	$get_store = "SELECT * FROM `stores`";
	
	$run_store = mysql_query($get_store);
	
	
	while ($row_store=mysql_fetch_array($run_store)) {

	$store_id = $row_store['store_id'];
	$store_name = $row_store['store_name'];
	$store_zip = $row_store['zipcode'];
	
	echo "<option value= '$store_id'><a href='#'>$store_name, $store_zip</a></option>";
	}
	
}



?>