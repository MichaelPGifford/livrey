<?php
session_start();
//error_reporting(0);


require 'database/connect.php';
require 'functions/general.php';
require 'functions/users.php';
require 'functions/categories.php';
require 'functions/tax.php';
require 'functions/cart.php';
require 'functions/products.php';
require 'functions/insert-product.php';
require 'functions/order.php';
require 'functions/set-store.php';




$current_file = explode('/', $_SERVER['SCRIPT_NAME']);
$current_file = end($current_file);

if (logged_in() === true) {
	$session_user_id = $_SESSION['user_id'];
	$user_data = user_data($session_user_id, 'user_id', 'username', 'password', 'first_name', 'last_name', 'email', 'password_recover', 'type', 'allow_email', 'profile', 'shopper', 'zipcode', 'phone_number');

	if (user_active($user_data['username']) === false) {
		session_destroy();
		
		echo("<script>location.href = 'http://livrey.com/index.php';</script>");
	}
	if ($current_file !== 'changepassword.php' && $user_data['password_recover'] == 1) {
		
		echo("<script>location.href = 'http://livrey.com/changepassword.php?force';</script>");
	}
}

$errors = array();
?>