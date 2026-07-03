<!doctype html>
<html>
<?php include 'includes/head.php'; ?>
<body style='background-color:#EEEEEE'>
<div class='row'>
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
 <div>
 <ul class="nav navbar-nav navbar-left">
            
            <li style='border-radius:5px;' class="menu-item dropdown">
              <a style=' color:black;' href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-labelledby="dropdownMenu1"><span style="font-size: 16px; font-weight: bold;">Categories<span class="caret"></span></a>
              <ul class="dropdown-menu" role="menu">

                
				
              </ul>
            </li>
          </ul>
	</div>	  
	<div class='container'>
	<ul class="nav navbar-nav navbar-right">
           
            <li style='' class="menu-item dropdown">
              <a style='color:black;background-color:transparent;' href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-labelledby="dropdownMenu1"><span style="font-size: 15px; font-weight: bold; background-color:#ee8b46; color:white;border: 6px solid #ee8b46; border-radius:3px;"> Items <span class="glyphicon glyphicon-shopping-cart"></span><span class='caret'</span></a>
              <ul style='height:550px;overflow:auto;'class="dropdown-menu" role="menu">
				<li><div class='container col-xs-12'></div></li>
				<li class='col-xs-10'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total: $</li>
				<li>
				
					<div class='text-center'>
					
					
						<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
							
							
							
						
					</div>
				</li>
				
				
              </ul>
            </li>
          </ul>
	</div>	  
	  
	  
    </nav>
	
	
	
</div>