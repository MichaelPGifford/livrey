<?php
include 'core/init.php';
if(logged_in() === false){
	
		echo("<script>location.href = 'http://livrey.com/sign-in.php';</script>");
}
zipcode_redirect();
application_redirect();
shopper_redirect();
change_store();
?>

<?php
include 'includes/overall/store-header.php';

?>

<u><div class='lead '><br><br><br>
<h2 class= ''>Account</h2>
</div></u>


<?php
include 'includes/changepassword.php';
?>
