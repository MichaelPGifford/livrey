<?php

use PayPal\Api\Payer;
use PayPal\Api\Item;
use PayPal\Api\ItemList;
use PayPal\Api\Details;
use PayPal\Api\Amount;
use PayPal\Api\Transaction;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Payment;

require 'core/init.php';
require 'app/start.php';
zipcode_redirect();
application_redirect();
shopper_redirect();
change_store();

if(logged_in() === false) {
		
		echo("<script>location.href = 'http://livrey.com/sign-in.php';</script>");
	}

$paypal_price = paypal_price();
$paypal_delivery = paypal_delivery();

//change
$product = 'Livery Grocery Delivery Service';
$price = $paypal_price;

//shipping for total price 10%
$shipping = $paypal_delivery;


$total = $price + $shipping;

$payer = new Payer();
$payer->setPaymentMethod('paypal');
//change to variables
$item = new Item();
$item->setName($product)
	->setCurrency('USD')
	->setQuantity(1)
	->setPrice($price);
	
$itemList = new ItemList();
//array of items to pay for
$itemList->setItems([$item]);

$details = new Details();
$details->setShipping($shipping)
	->setSubtotal($price);
	
$amount = new Amount();
$amount->setCurrency('USD')
	->setTotal($total)
	->setDetails($details);
	
$transaction = 	new Transaction();
$transaction -> setAmount($amount)
	->setItemList($itemList)
	->setDescription('PayForSomething Payment')
	->setInvoiceNumber(uniqid());
	
$redirectUrls = new RedirectUrls();
$redirectUrls->setReturnUrl(SITE_URL . '/pay.php?success=true')
	->setCancelUrl(SITE_URL . '/pay.php?success=false');
	
$payment = new Payment();
$payment ->setIntent('sale')
	->setPayer($payer)
	->setRedirectUrls($redirectUrls)
	->setTransactions([$transaction]);
	
try{
	$payment->create($paypal);
} catch(Exception $e) {
	die($e);
}

$approvalUrl = $payment->getApprovalLink();


echo("<script>location.href = '{$approvalUrl}';</script>");

?>