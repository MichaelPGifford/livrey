<?php
include 'core/init.php';
logged_in_redirect();

	include 'includes/overall/header.php';


if (empty($_POST) === false) {
	$required_fields = array('username', 'password', 'password_again', 'first_name', 'email');
	foreach($_POST as $key=>$value) {
		if (empty($value) && in_array($key, $required_fields) === true) {
			$errors[] = 'Fields marked with an asterisk are required';
			break 1;
		}
	}
	
	if (empty($errors) === true) {
		if (user_exists($_POST['username']) === true) {
			$errors[] = 'Sorry, the username \'' . $_POST['username'] . '\' is already taken';
		}
		if (preg_match("/\\s/", $_POST['username']) == true) {
			$errors[] = 'Your username must not contain any spaces.';
		}
		if (strlen($_POST['password']) < 6) {
			$errors[] = 'Your password must be at least 6 characters';
		}
		if ($_POST['password'] !== $_POST['password_again']) {
			$errors[] = 'Your passwords do not match';
		}
		if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) === false) {
			$errors[] = 'A valid email address is required';
		}
		if (email_exists($_POST['email']) === true) {
			$errors[] = 'Sorry, the email \'' . $_POST['email'] . '\' is already in use';
		}
	}
}

?>


<?php
if (isset($_GET['success']) === true && empty($_GET['success']) === true) {
	echo 'You\'ve been registered successfully! Please check your email to activate your account.';
} else {
	if (empty($_POST) === false && empty($errors) === true) {
		$register_data = array(
			'username' 		=> $_POST['username'],
			'password' 		=> $_POST['password'],
			'first_name' 	=> $_POST['first_name'],
			'last_name' 	=> $_POST['last_name'],
			'email' 		=> $_POST['email'],
			'email_code'	=> md5($_POST['username'] + microtime())
		);
		
		register_user($register_data);
		
		echo("<script>location.href = 'http://livrey.com/index.php?success';</script>");
		
	} else if (empty($errors) === false) {
		echo output_errors($errors);
	}
?>
	
	<div>
				<div class='col-xs-6 col-xs-offset-3 text-center lead'>
					
					<p>Safe and Friendly Service with Delivery in one hour.</p>
				</div>
				<div class='col-xs-6 col-xs-offset-3 text-center lead'>
					<p>SIGNUP TODAY!</p>
				</div>	
				<div class='row'>
				<div class='col-xs-2 col-xs-offset-5 text-center lead'>	
					<form class='' action='' method='post'>
						<input class='form-group form-control' type="text" placeholder="Username" name="username">
						<input class='form-group form-control' type="text" placeholder="First Name" name="first_name">
						<input class='form-group form-control' type="text" placeholder="Last Name" name="last_name">
						
						<input class='form-group form-control' type="text" placeholder="Email" name="email">
						<input class='form-group form-control' type="password" placeholder="Password" name="password">
						<input class='form-group form-control' type="password" placeholder="Confirm Password" name="password_again">

						
						<input class='btn well well-sm col-md-8 col-md-offset-2' style='background-color:#ee8b46; color:white;' type="submit" value="SIGN UP">
					</form>
				</div>	
				</div>
				<div class='col-xs-4 col-xs-offset-4 text-center'>
					<p>Already have an account?<a href="sign-in.php">Sign in</a></p>
				</div>	
					
					
	</div>


<?php 
}
include 'includes/overall/footer.php'; ?>