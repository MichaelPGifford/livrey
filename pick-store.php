<?php
include 'core/init.php';
zipcode_redirect();
shopper_redirect();
application_redirect();
if(logged_in() === false) {
		
		echo("<script>location.href = 'http://livrey.com/sign-in.php';</script>");
	}
?>
<?php include 'includes/head.php'; ?>
<body style='background-color:#EEEEEE;'><br>
<div  class='col-sm-12 text-center'><br>
<p style='font-size: 40px; color:#4d4d4d;' class='lead'>Choose from stores with zipcode, <?php getZip(); ?></p>
<p class='lead text-center'><a style='text-decoration:none;' href='choose-store.php'><span style='color:#db4437;' class='glyphicon glyphicon-map-marker'> </span>Change Zipcode</a></p><br><br><br>
</div>
<br><br><br><br><br><br><br><br>
<div class='contianer'>
<ul class='col-sm-10 col-sm-offset-1 list-unstyled list-inline'>
<?php setStore(); ?>

</ul>
</div><br><br>
<?php include 'includes/overall/footer.php'; ?>