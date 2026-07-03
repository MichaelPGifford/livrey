<?php

include 'core/init.php';
if(logged_in() === false) {
		
		echo("<script>location.href = 'http://livrey.com/sign-in.php';</script>");
	}
if(inputPaypalRedirect() <= 1){
	
		
		echo("<script>location.href = 'http://livrey.com/input-paypal.php';</script>");
}
deliveryRedirect();
application_redirect();
regular_redirect();
include 'includes/overall/shopper-header.php';
?>
<div class='container'><br><br><br><br><br><br><br>
<ul class='list-unstyled list-inline text-center'>
<?php address(); ?>


</ul>
</div>

<?php
include 'includes/overall/footer.php';
?>