<?php
include 'core/init.php';
regular_redirect();
application_redirect();
if(logged_in() === false) {
		
		echo("<script>location.href = 'http://livrey.com/sign-in.php';</script>");
	}
?>
<?php include 'includes/head.php'; ?>
<?php


if (empty($_POST) === false) {
	$required_fields = array('paypal');
	foreach($_POST as $key=>$value) {
		if (empty($value) && in_array($key, $required_fields) === true) {
			$errors[] = 'Fields marked with an asterisk are required';
			break 1;
		}
	}
	
	
}

?><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>

<?php
if (isset($_GET['success']) === true && empty($_GET['success']) === true) {
	
	echo("<script>location.href = 'http://livrey.com/orders.php';</script>");
} else {
	if (empty($_POST) === false && empty($errors) === true) {
		$register_data = array(
			'paypal' 		=> $_POST['paypal']
			
		);
		
		register_paypal($register_data);
		
		echo("<script>location.href = 'http://livrey.com/input-paypal.php?success';</script>");
		
	} else if (empty($errors) === false) {
		echo output_errors($errors);
	}
?>
<div  class='col-xs-2 col-xs-offset-5 text-center lead'>
					<form  class='' action='' method='post'>
						<input style='height:50px; font-size:24px;' class='form-group form-control' type="text" placeholder="Paypal Email" name="paypal">
						

						
						<input class='btn well well-sm col-md-8 col-md-offset-2' style='background-color:#ee8b46; color:white; height:50px;font-size:16px;' type="submit" value="Start Delivering">
					</form>
				</div>	
				
<?php } include 'includes/overall/footer.php'; ?>