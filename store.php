<?php
include 'core/init.php';
zipcode_redirect();
application_redirect();
shopper_redirect();
change_store();
if(logged_in() === false) {
		
		echo("<script>location.href = 'http://livrey.com/sign-in.php';</script>");
	}

if(confirmPageRedirect_new() === true){
	
	echo("<script>location.href = 'http://livrey.com/confirm.php';</script>");
	
}
if(confirmRedirect() >= 2){
	echo("<script>location.href = 'http://livrey.com/confirm.php';</script>");
}
?>


<?php
include 'includes/overall/store-header.php';

?>
<?php
cart();
?>

<br><br><br><br><br><br><br><br><br>
<?php
if(!isset($_GET['cat'])){
	?>
<div> 
<div class='col-xs-3 lead'>
<h2 style='color:#7F7F7F;'>&nbsp;  Popular Products</h2>
</div>

<ul class='col-xs-12 row row-horizon' style='list-style-type:none;'>

<?php getPro(); ?>
<?php getCatPro(); ?>
</ul>

</div>

<div>
<div class='col-xs-3 lead'>
<h2 style='color:#7F7F7F;'>&nbsp; Produce</h2>
</div>
<ul class='col-xs-12 row row-horizon' style='list-style-type:none;'>
<?php getProduce(); ?>
<?php getCatPro(); ?>
</ul>
</div>

<div>
<div class='col-xs-3 lead'>
<h2 style='color:#7F7F7F;'>&nbsp;  Meat & Seafood</h2>
</div>
<ul class='col-xs-12 row row-horizon' style='list-style-type:none;'>
<?php getMeat_Seafood(); ?>
<?php getCatPro(); ?>
</ul>
</div>

<div>
<div class='col-xs-3 lead'>
<h2 style='color:#7F7F7F;'>&nbsp; Deli</h2>
<h2 style='color:#7F7F7F;'>&nbsp; </h2>
</div>
<ul class='col-xs-12 row row-horizon' style='list-style-type:none;'>
<?php getDeli(); ?>
<?php getCatPro(); ?>
</ul>
</div>

<div>
<div class='col-xs-3 lead'>
<h2 style='color:#7F7F7F;'>&nbsp; Bakery</h2>
</div>
<ul class='col-xs-12 row row-horizon' style='list-style-type:none;'>
<?php getBakery(); ?>
<?php getCatPro(); ?>
</ul>
</div>

<div>
<div class='col-xs-3 lead'>
<h2 style='color:#7F7F7F;'>&nbsp; Dairy & Eggs</h2>
</div>
<ul class='col-xs-12 row row-horizon' style='list-style-type:none;'>
<?php getDairy(); ?>
<?php getCatPro(); ?>
</ul>
</div>

<div>
<div class='col-xs-3 lead'>
<h2 style='color:#7F7F7F;'>&nbsp; Canned Goods</h2>
</div>
<ul class='col-xs-12 row row-horizon' style='list-style-type:none;'>
<?php getCans(); ?>
<?php getCatPro(); ?>
</ul>
</div>
<?php 
} 
else{
?>
<div class='col-xs-3 lead'>
<h2 style='color:#7F7F7F;'>&nbsp; <?php getCatName(); ?></h2>
</div>
	
<ul class='col-xs-12' style='list-style-type:none;'>

<?php getCatPro(); ?>
</ul>
</div>
<?php
}
?>



<?php
include 'includes/overall/footer.php';
if(isset($_GET['qty-raise']) || isset($_GET['qty-lower'])){
?>
<span style="display:none;">
	TOTALPRICE<?php total_price();?>TOTALPRICE
</span>
<?php
}
?>