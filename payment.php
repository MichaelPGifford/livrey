<?php
include 'core/init.php';


if(logged_in() === false) {
		
		echo("<script>location.href = 'http://livrey.com/sign-in.php';</script>");
	}
	
if(payment_redirect() === false){
	
	echo("<script>location.href = 'http://livrey.com/delivery.php';</script>");
	
}
if(confirmPageRedirect_new() === true){
	
	echo("<script>location.href = 'http://livrey.com/confirm.php';</script>");
}
if(confirmRedirect() >= 2){
	
	echo("<script>location.href = 'http://livrey.com/confirm.php';</script>");
}
?>

<!doctype html>
<html>
<?php include 'includes/head.php'; ?>
<body style='background-color:#EEEEEE'>
<nav style='padding-bottom:1em;' class="navbar navbar-default navbar-fixed-top">
<div class="container">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-labelledby="dropdownMenu1" aria-controls="navbar">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="navbar-brand" style='color:#60AB59; font-size:42px;' href="index.php">Livry<span>&#0153</span></a>
        </div>
		
		<div class="col-xs-9">
            <form action='results.php' class= "navbar-form" role="search">
                <div class="input-group col-xs-12">
                    <input type="text" class="form-control" placeholder="Search" name="user_query">
                    <div class="input-group-btn">
                        <button name='search' class="btn btn-default" type="submit"><i class="glyphicon glyphicon-search"></i></button>
                    </div>
                </div>
            </form>
        </div> 
		
        <div id="navbar" class="navbar-collapse collapse">
          <ul class="nav navbar-nav navbar-right">
            
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-labelledby="dropdownMenu1"><span style="color:black; font-size: 16px; font-weight: bold;">Hi, <?php echo $user_data['first_name']; ?><br></span><span style='font-size: 11px;'>Manage Profile</span><span class="caret"></span></a>
              <ul class="dropdown-menu" role="menu">
                <li><a href="profile.php">Account</a></li>
                <li><a href="#">Order History</a></li>
               
                <li class="divider"></li>
                
                <li><a href="logout.php">Logout</a></li>
               
              </ul>
            </li>
          </ul>
         
        </div><!--/.nav-collapse -->
			  
</div>
</nav>
<br><br><br><br><br><br>
<div class='container'>
<div style='color:gray;' class='text-center lead'>
<span style='font-size:45px;'>Delivery</span>
<span class='glyphicon glyphicon-menu-right'></span>
<span style='font-size:45px; color:#60AB59;'>Payment</span>
<span class='glyphicon glyphicon-menu-right'></span>
<span style='font-size:45px;'>Confirm</span>
</div>
</div>

<div class='container'>

	<div style='border:1px solid gray; border-radius: 5px; background-color:White;' class='col-xs-8 col-xs-offset-2'>
		<br><br>

		<div class='col-xs-12 lead'>
		<p>Subtotal:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style='font-size:30px;'>$<?php total_price(); ?></span></p>
		<br>
		<p>Delivery Fee:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style='font-size:30px;'>$<?php total_delivery(); ?> </span></p><br>
		<div style='border-top:1px solid gray;'><br>
		<p>Total:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style='font-size:30px;'>$<?php total_final(); ?></p>
		<div>
		</div>
		
		
		<a href='checkout.php' class='btn well well-sm col-md-1 col-md-offset-10' style='background-color:#ee8b46; color:white;'>NEXT</a>
	</div>

</div></div></div><br>
<?php 
include 'includes/overall/footer.php';
 ?>

