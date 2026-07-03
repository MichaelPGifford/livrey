<?php
include 'core/init.php';
shopper_redirect();
application_redirect();
if(logged_in() === false) {
		
		echo("<script>location.href = 'http://livrey.com/sign-in.php';</script>");
	}
?>
<?php include 'includes/head.php'; ?>
<?php


if (empty($_POST) === false) {
	$required_fields = array('zipcode');
	foreach($_POST as $key=>$value) {
		if (empty($value) && in_array($key, $required_fields) === true) {
			$errors[] = 'Fields marked with an asterisk are required';
			break 1;
		}
	}
	
	if (empty($errors) === true) {
	
		if (strlen($_POST['zipcode']) != 5) {
			$errors[] = 'Your zipcode must be 5 characters';
		}
		
	}
}

?><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>

<?php
if (isset($_GET['success']) === true && empty($_GET['success']) === true) {
	
	echo("<script>location.href = 'http://livrey.com/pick-store.php';</script>");
} else {
	if (empty($_POST) === false && empty($errors) === true) {
		$register_data = array(
			'zipcode' 		=> $_POST['zipcode']
			
		);
		
		register_zipcode($register_data);
	
		echo("<script>location.href = 'http://livrey.com/choose-store.php?success';</script>");
		
		
	} else if (empty($errors) === false) {
		echo output_errors($errors);
	}
?>
<div  class='col-xs-2 col-xs-offset-5 text-center lead'>
					<form  class='' action='' method='post'>
						<input style='height:50px; font-size:24px;' class='form-group form-control' type="text" placeholder="Zipcode" name="zipcode">
						

						
						<input class='btn well well-sm col-md-8 col-md-offset-2' style='background-color:#ee8b46; color:white; height:50px;font-size:18px;' type="submit" value="Find Stores">
					</form>
				</div>	
				
<?php } include 'includes/overall/footer.php'; ?>