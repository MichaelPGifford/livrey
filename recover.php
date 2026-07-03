<?php
include 'core/init.php';
logged_in_redirect();
include 'includes/overall/header.php';
if (isset($_GET['username']) === true){
	$text = 'Recover your username';
}
else{
	if(isset($_GET['password']) === true){
		$text = 'Recover your password';
	}
}
?>

<h1><? echo $text ?></h1>
<?php

if (isset($_GET['success']) === true && empty($_GET['success']) === true) {
?>
	<p class='text-center'>Thanks, we've emailed you.</p>
<?php
} else {
	$mode_allowed = array('username', 'password');
	
		
	if (isset($_GET['mode']) === true && in_array($_GET['mode'], $mode_allowed) === true) {
		if (isset($_POST['email']) === true && empty($_POST['email']) === false) {
			if (email_exists($_POST['email']) === true) {
				recover($_GET['mode'], $_POST['email']);
				
				echo("<script>location.href = 'http://livrey.com/recover.php?success';</script>");
			} else {
				echo "<p class='text-center'>Oops, we couldn\'t find that email address!</p>";
			}
		}
	?>
	<div class= 'col-xs-12 text-center lead'>
		<?php 
					if ($_GET['mode'] === $mode_allowed['0']) {
						echo '<p>Lost Your Username?</p>';
					}
						else{
							if($_GET['mode']=== $mode_allowed['1']){
								echo '<p>Lost Your Password?</p>';
							}
						}
				?>
	</div>
	
	
		<div class='col-xs-2 col-xs-offset-5 text-center lead'>
				
					<form class='' action='' method='post'>
						<input class='form-group form-control' type="text" placeholder="Email" name="email">
						
						<input class='btn well well-sm col-md-8 col-md-offset-2' style='background-color:#ee8b46; color:white;' type="submit" value="Recover">
					</form>
		</div>	
		<div class= 'col-xs-12 text-center'> 
		<p>Don't have an account?<a href='index.php'>Sign Up</a></p><br>
		</div>
	
		
		
		
	<?php
	} else {
		echo("<script>location.href = 'http://livrey.com/index.php';</script>");
	}
}
?>

<?php include 'includes/overall/footer.php'; ?>