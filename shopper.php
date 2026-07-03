<?php
include 'core/init.php';
application_redirect();
shopper_redirect();
include 'includes/overall/jobs-header.php';
if (empty($_POST) === false) {
	$required_fields = array('username', 'password', 'last_name', 'first_name', 'email','zipcode', 'phone_number');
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
		
		if (strlen($_POST['zipcode']) != 5) {
			$errors[] = 'Please enter a valid zipcode.';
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
	echo("<script>location.href = 'http://livrey.com/sign-in.php';</script>");
} else {
	if (empty($_POST) === false && empty($errors) === true) {
		$register_data = array(
			'username' 		=> $_POST['username'],
			'password' 		=> $_POST['password'],
			'first_name' 	=> $_POST['first_name'],
			'last_name' 	=> $_POST['last_name'],
			'email' 		=> $_POST['email'],
			'phone_number' 	=> $_POST['phone_number'],
			'zipcode'		=> $_POST['zipcode'],
			'shopper'		=> 1,
			'active'		=> 1
		);
		
		register_shopper($register_data);
		
		echo("<script>location.href = 'http://livrey.com/shopper.php?success';</script>");
		
	} else if (empty($errors) === false) {
		echo output_errors($errors);
	}
?>
<div style='background: #EEEEEE url(images/filter_food.jpg) center top no-repeat;' class='col-sm-12'>
<div class='col-sm-4 col-sm-offset-8 lead'><br><br><br>
<br><p style='color:white;font-size:36px;'>Deliver Groceries and earn up to $30 an Hour!</p>
<div style='border-top:1px solid black;' class='col-sm-12 col-sm-offset-'>

</div><br>
<div class='col-sm-12'>
<p style='color:white;'>Work when you choose, with Livry.</p>
</div>
</div>

<div  class='col-sm-6'><br><br>
<div class='col-sm-8 col-sm-offset-2' style='background-color:white; border:1px solid gray; border-radius:6px;'><br>
<div  style='font-size:30px;' class='col-xs-6 col-xs-offset-3 text-center lead'>
					<p>Apply Now</p>
				</div>	
				<div class='row'>
				<div class='col-sm-8 col-sm-offset-2 text-center lead'>	
					<form class='' action='' method='post'>
						<input class='form-group form-control' type="text" placeholder="* Username" name="username">
						<input class='form-group form-control' type="password" placeholder="* Password" name="password">
						
						<input class='form-group form-control' type="text" placeholder="* First Name" name="first_name">
						<input class='form-group form-control' type="text" placeholder="* Last Name" name="last_name">
						
						<input class='form-group form-control' type="text" placeholder="* Email" name="email">
						<input class='form-group form-control' type="text" placeholder="* Phone Number" name="phone_number">
						<input class='form-group form-control' type="text" placeholder="* Zipcode" name="zipcode">

						<div><br>
						<input class='btn well well-sm col-md-8 col-md-offset-2' style='background-color:#ee8b46; color:white;' type="submit" value="NEXT">
						</div>
					</form>
</div>
</div>
</div>

</div>


</div>
<div class='col-sm-12'>
<div class='text-center'>
<h2 style='color:#757575; font-size:38px;'>How it works</h2>
</div><br>
<div class='col-sm-10 col-sm-offset-1 text-center'>
<p style='color:#7F7F7F; font-size:24px;'>Work whenever you feel like it & choose the orders that you want to deliver.</p>
</div><br>
<div class='col-sm-10 col-sm-offset-1 text-center pull-left'><br><br>

<div style='border:1px solid gray; border-radius:6px; background-color:white' class='col-sm-3 col-sm-offset-'><br>
<i style='font-size:60px;' class='glyphicon glyphicon-phone'></i>
<div class='col-sm-10 col-sm-offset-1'><br>
<p style='color:#7F7F7F;'>Accept an Order with your Smartphone</p>
</div>
</div>

<div style='border:1px solid gray; border-radius:6px; background-color:white' class='col-sm-3 col-sm-offset-1'><br>
<i style='font-size:60px;' class='glyphicon glyphicon-shopping-cart'></i>
<div class='col-sm-10 col-sm-offset-1'><br>
<p style='color:#7F7F7F;'>Shop For & Deliver Groceries</p>
</div>
</div>

<div style='border:1px solid gray; border-radius:6px; background-color:white' class='col-sm-3 col-sm-offset-1'><br>
<i style='font-size:60px;' class='glyphicon glyphicon-credit-card'></i>
<div class='col-sm-10 col-sm-offset-1'><br>
<p style='color:#7F7F7F;'>Get paid Instantly</p><br>
</div>
</div>
</div>
</div>
<?php } include 'includes/overall/footer.php';  ?>