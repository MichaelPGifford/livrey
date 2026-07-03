<?php

include 'core/init.php';
nodeliveryRedirect();
include 'includes/overall/shopper-header.php';
?>
<div style='background-color:white;' class='col-sm-12'><br><br><br><br><br>
<div class='col-sm-12'>
<div style = 'font-size:36px; border-bottom:1px solid gray;' class='col-sm-12 lead text-center'>
<p><?php storeName(); ?></p>
<p style='font-size:18px;'>Make sure the customer clicks confirm upon delivery, so you receive payment.</p>
</div>
<div class='col-sm-12' style='border-bottom: 1px solid gray;'>
<div class='col-sm-2 col-sm-offset-3'>
<p><strong>Image</strong></p>
</div>

<div class='col-sm-4'>
<p><strong>Product</strong></p>
</div>

<div class='col-sm-2'>
<p style='font-size:15px;'><strong>Quantity</strong></p>
</div>
</div>

<?php getOrder(); ?>

<div>
<br><div class='col-sm-2 col-sm-offset-1'>
<p><strong>Street Address:</strong></p>
</div>

<div class='col-sm-2'>
<p><strong>Zipcode:</strong></p>
</div>

<div class='col-sm-2'>
<p><strong>Apt No:</strong></p>
</div>

<div class='col-sm-2'>
<p><strong>Note:</strong></p>
</div>

<div class='col-sm-2'>
<p><strong>Instructions:</strong></p>
</div>
</div>



<?php getAddressData(); ?>

</div>
</div>
<?php include 'includes/overall/footer.php'; ?>