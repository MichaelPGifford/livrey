<?php

require 'vendor/autoload.php';

define('SITE_URL', 'http://livrey.com/');

$paypal = new \PayPal\Rest\ApiContext(
	new \PayPal\Auth\OAuthTokenCredential(
		'YOUR_PAYPAL_CLIENT_ID',
		'YOUR_PAYPAL_CLIENT_SECRET'
	)
);

?>