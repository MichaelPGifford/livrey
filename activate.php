<?php
include 'core/init.php';
logged_in_redirect();
include 'includes/overall/header.php';

if (isset($_GET['success']) === true && empty($_GET['success']) === true) {
?>
	<h2 class='text-center'>Thanks, we've activated your account...</h2>
	<p class='text-center'>You're free to log in!</p>
<?php
} else if (isset($_GET['email'], $_GET['email_code']) === true) {

	$email 		= trim($_GET['email']);
	$email_code = trim($_GET['email_code']);
	
	if (email_exists($email) === false) {
		$errors[] = 'Oops, something went wrong, and we couldn\'t find that email address!';
	} else if (activate($email, $email_code) === false) {
		$errors[] = 'We had problems activating your account';
	}
	
	if (empty($errors) === false) {
	?>
		<h2>Oops...</h2>
	<?php
		echo output_errors($errors);
	} else {
		
		echo("<script>location.href = 'http://livrey.com/activate.php?success';</script>");
	}

} else {
	echo("<script>location.href = 'http://livrey.com/index.php';</script>");
	
}

include 'includes/overall/footer.php';
?>