<?php
include 'core/init.php';
if(logged_in() === false) {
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
<br><br><br><br><br><br><br>
<div>
<div class='col-xs-4 lead'>
<h2 style='color:#7F7F7F;'>&nbsp; Searching for <b style='color:black;'>"<?php if(isset($_GET['user_query'])){
	echo $_GET['user_query'];
	
} ?>"</b></h2>
</div>
<?php cart(); ?>
<ul class='col-xs-12' style='list-style-type:none;'>
<?php searchPro(); ?>

</ul>
</div>


<?php
include 'includes/overall/footer.php';
?>