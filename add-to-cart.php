<?php
ini_set("display_errors",true);
header("Content-Type: text/html; charset=utf-8;");

include("core/init.php");

$pro_id = $_GET["add_cart"];

if(isset($_GET["minus"])){
	
	$minus = true;
	
	cart($minus);
	
}else{
	
	cart();
	
}

?>

<ul id="mini_cart" data-total_items="<?php total_items(); ?>" style="height:550px;overflow:auto;width:325%;" class="dropdown-menu" role="menu">
	
	<li><div class="container col-xs-12"><?php update_cart(); ?></div></li>
	
	<li class="col-xs-10">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total: $<span id="showtotalprice"><?php total_price();?></span></li>
	
	<li>
		<div class="text-center">
		
			<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
			
			<?php
				
				totalQty();

			?>

		</div>
	</li>
	
</ul>

