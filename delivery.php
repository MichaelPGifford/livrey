<?php

include 'core/init.php';
if(logged_in() === false) {
		
		echo("<script>location.href = 'http://livrey.com/sign-in.php';</script>");
	}
if(payment_redirect() === true){
	
	
		echo("<script>location.href = 'http://livrey.com/payment.php';</script>");
	
}
application_redirect();
shopper_redirect();

?>
<?php
delivery_redirect();
	if (empty($_POST) === false) {
	$required_fields = array('address', 'zipcode', 'order_instructions');
	foreach($_POST as $key=>$value) {
		if (empty($value) && in_array($key, $required_fields) === true) {
			$errors[] = 'Fields marked with an asterisk are required';
			break 1;
		}
	}
	
	if (empty($errors) === true) {
		
		
		if (strlen($_POST['zipcode']) != 5) {
			$errors[] = 'Please Enter a 5 Digit Zipcode.';
		}
		
		
		
	}
} 

	 

?>

<?php
include 'includes/overall/delivery-header.php';
?>
<div class='container'>

	<div style='border:1px solid gray; border-radius: 5px; background-color:White;' class='col-xs-8 col-xs-offset-2'>
		<br><br>
<?php 
		if (isset($_GET['success']) === true && empty($_GET['success']) === true) {
	echo("<script>location.href = 'http://livrey.com/payment.php';</script>");
}
else{	
	if (empty($_POST) === false && empty($errors) === true) {
		$address_data = array(
			'id'				=> $_SESSION['user_id'],
			'street' 			 => $_POST['address'],
			'zipcode' 		 => $_POST['zipcode'],
			'apt' 			 => $_POST['apt_number'],
			'note' 				 => $_POST['note'],
			'order_instructions' => $_POST['order_instructions'],
			'in_progress' 		=> 0
		);
		
		store_address($address_data);
		
		echo("<script>location.href = 'http://livrey.com/delivery.php?success';</script>");
	}	else if (empty($errors) === false) {
		echo output_errors($errors);
	}
?>
		<div class='col-xs-12'>
		<form action='' method='post'>
			
			<div class='col-xs-6 col-xs-offset-3'>
			
			<input class='form-group form-control' type="text" placeholder="* Street Address" name="address">
			
			<input class='form-group form-control' type="text" placeholder="Apt Number" name="apt_number">
			<input class='form-group form-control' type="text" placeholder="* Zip Code" name="zipcode">
			<input class='form-group form-control' type="text" placeholder="Note e.g. your door code(optional)" name="note">
			<textarea class='form-group form-control' type="text" placeholder="* Phone Number - Call me when you arrive" name="order_instructions" cols="30" rows="8"></textarea>
			</div>

			<br><br>
			<div class='row'>
			<input class='btn well well-sm col-xs-1 col-xs-offset-10' style='background-color:#ee8b46; color:white;' type="submit" value="NEXT">
			</div>
			
		</form>
		</div>
		
	</div>

</div><br>
<?php }
include 'includes/overall/footer.php';
 ?>