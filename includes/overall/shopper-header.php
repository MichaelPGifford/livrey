<!doctype html>
<html>
<?php include 'includes/head.php'; ?>
<body style='background-color:#EEEEEE'>
<nav style='padding-bottom:1em;' class="navbar navbar-default navbar-fixed-top">
<div class="container">

	
	<div class='col-xs-5'><br>
	<ul class='list-unstyled list-inline'>
	<li><a href='jobs.php' class='btn btn-md btn-success'>Jobs</a></li>
	<li><a href='contact.php' class='btn btn-md btn-default'>Contact</a></li>
	<li><a href='help.php' class='btn btn-md btn-success'>Help</a></li>
	
	</ul>
	</div>
	<div class='nav nav-brand col-xs-2'>
		<a class="navbar-brand pull-right" style='color:#60AB59; font-size:42px;' href="index.php">Livry<span>&#0153</span></a>
		
	</div>
	
		<div id="navbar" class="navbar-collapse collapse col-sm-1 pull-right">
          <ul class="nav navbar-nav navbar-right">
            
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-labelledby="dropdownMenu1"><span style="color:black; font-size: 16px; font-weight: bold;">Hi, <?php echo $user_data['first_name']; ?><br></span><span style='font-size: 11px;'>Manage Profile</span><span class="caret"></span></a>
              <ul class="dropdown-menu" role="menu">
				<li><a href="input-paypal.php">Update Paypal</a></li>
				<li><a href="changepassword.php">Change Password</a></li>
                <li class='divider'></li>
                <li><a href="logout.php">Logout</a></li>
               
              </ul>
            </li>
          </ul>
         
        </div><!--/.nav-collapse -->
	
	

</div>
</nav>

