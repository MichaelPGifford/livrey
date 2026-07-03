<?php

use PayPal\Api\Payment;
use PayPal\Api\PaymentExecution;

require 'app/start.php';
require 'core/init.php';
if(logged_in() === false) {
		
		echo("<script>location.href = 'http://livrey.com/sign-in.php';</script>");
	}

if(!isset($_GET['success'], $_GET['paymentId'], $_GET['PayerID'])){
	
	echo("<script>location.href = 'http://livrey.com/store.php';</script>");
}
if((bool)$_GET['success'] === false) {
	
	echo("<script>location.href = 'http://livrey.com/store.php';</script>");
}

$paymentId = $_GET['paymentId'];
$payerId = $_GET['PayerID'];

$payment = Payment::get($paymentId, $paypal);

$execute = new PaymentExecution();
$execute->setPayerId($payerId);

try {
	$result = $payment->execute($execute,$paypal);
} catch (Exception $e) {
	$data = json_decode($e->getData());
	echo $data->message;
	die();
}
$id = $_SESSION['user_id'];
if(isset($_GET['success']) === true){
$query = "UPDATE `db578030583`.`address` SET `in_progress` = '1' WHERE `address`.`id` = '$id'";
mysql_query($query);
}
echo("<script>location.href = 'http://livrey.com/confirm.php';</script>");
?>