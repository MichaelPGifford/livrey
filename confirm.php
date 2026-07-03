<?php

include 'core/init.php';
zipcode_redirect();
application_redirect();
shopper_redirect();
change_store();

if(logged_in() === false) {
		
		echo("<script>location.href = 'http://livrey.com/sign-in.php';</script>");
	}
if(confirmPageRedirect() === true){
	
	echo("<script>location.href = 'http://livrey.com/payment.php';</script>");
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
<span style='font-size:45px;'>Payment</span>
<span class='glyphicon glyphicon-menu-right'></span>
<span style='font-size:45px; color:#60AB59;'>Confirm</span>
</div>
</div>

<br>

	<div style='border-top:1px solid gray;border-bottom:1px solid gray; border-radius: 1px; background-color:#ffffff;' class='col-xs-12'>
		
		<div class='col-xs-10 col-xs-offset-1 lead text-center'>
		<h2 style='color:#60AB59;font-size:40px;'>Thank You For Shopping With Livry</h2>
		<br></div>
		<div style = 'color:#484848;' class='col-xs-11 col-xs-offset-1 lead'>
			<?php paypal_send(); ?>
			<p>Your Order is awaiting the acceptance of a personal shopper.</p>
			<br>
			<p>Please click confirm on arrival of groceries to send your payment to your personal shopper.</p>
			<p style = 'font-size:15px;'>(button will appear as soon as your groceries are on their way.)</p>
			<br><br>
			
			
			<?php if(check_progress() > 1){
			echo "<a href='payout.php' class='btn btn-md btn-success col-md-1 pull-right'>CONFIRM</a>";
			}
			?>
		</div>
	</div>
<?php include 'includes/overall/footer.php' ?>
	