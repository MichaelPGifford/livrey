<?php
function tax(){
$id = $_SESSION['user_id'];
$get_zipcode = mysql_query("SELECT `zipcode` FROM `users` WHERE `user_id` = '$id'");
$row_zipcode = mysql_fetch_array($get_zipcode);
$zipcode = $row_zipcode['zipcode'];
//TN
if($zipcode >= 37010 && $zipcode <= 38589){
			$tax = 1.0975;
			return $tax;
}
//Alaska
if($zipcode >= 99501 && $zipcode <= 99950){
			$tax = 1.0975;
			return $tax;
}
//Alabama
if($zipcode >= 35004 && $zipcode <= 36925){
			$tax = 1.0975;
			return $tax;
}	
//Arkansas
if($zipcode >= 71601 && $zipcode <= 72959){
			$tax = 1.0975;
			return $tax;
}
//Arizona
if($zipcode >= 85001 && $zipcode <= 86556){
			$tax = 1.0975;
			return $tax;
}	
//Cali
if($zipcode >= 90001 && $zipcode <= 96162){
			$tax = 1.0975;
			return $tax;
}	
//Colorado
if($zipcode >= 80001 && $zipcode <= 81658){
			$tax = 1.0975;
			return $tax;
}			
//connecticut
if($zipcode >= 6001 && $zipcode <= 6928){
			$tax = 1.0975;
			return $tax;
}			
//DC
if($zipcode >= 20001 && $zipcode <= 20799){
			$tax = 1.0975;
			return $tax;
}		
//Delaware
if($zipcode >= 19701 && $zipcode <= 19980){
			$tax = 1.0975;
			return $tax;
}		
//florida
if($zipcode >= 32004 && $zipcode <= 34997){
			$tax = 1.0975;
			return $tax;
}			
//georgia
if($zipcode >= 30001 && $zipcode <= 31999){
			$tax = 1.0975;
			return $tax;
}			
//atlanta GA
if($zipcode >= 39901 && $zipcode <= 39901){
			$tax = 1.0975;
			return $tax;
}		
//hawaii
if($zipcode >= 96701 && $zipcode <= 96898){
			$tax = 1.0975;
			return $tax;
}	
//iowa
if($zipcode >= 50001 && $zipcode <= 52809){
			$tax = 1.0975;
			return $tax;
}			
//iowa omaha
if($zipcode >= 68119 && $zipcode <= 68120){
			$tax = 1.0975;
			return $tax;
}																																
//idaho
if($zipcode >= 83201 && $zipcode <= 83876){
			$tax = 1.0975;
			return $tax;
}	
//illinois
if($zipcode >= 60001 && $zipcode <= 62999){
			$tax = 1.0975;
			return $tax;
}	
//indiana
if($zipcode >= 46001 && $zipcode <= 47997){
			$tax = 1.0975;
			return $tax;
}	
//kansas
if($zipcode >= 66002 && $zipcode <= 67954){
			$tax = 1.0975;
			return $tax;
}	
//kentucky
if($zipcode >= 40003 && $zipcode <= 42788){
			$tax = 1.0975;
			return $tax;
}	
//louisiana
if($zipcode >= 70001 && $zipcode <= 71497){
			$tax = 1.0975;
			return $tax;
}	
//massachusettes
if($zipcode >= 1001 && $zipcode <= 2791){
			$tax = 1.0975;
			return $tax;
}	
//massachusettes ANDOVER
if($zipcode >= 5501 && $zipcode <= 5544){
			$tax = 1.0975;
			return $tax;
}	
//maryland
if($zipcode >= 20331 && $zipcode <= 21930){
			$tax = 1.0975;
			return $tax;
}	
//maine
if($zipcode >= 3901 && $zipcode <= 4992){
			$tax = 1.0975;
			return $tax;
}	
//michigan
if($zipcode >= 48001 && $zipcode <= 49971){
			$tax = 1.0975;
			return $tax;
}	
//minnesota
if($zipcode >= 55001 && $zipcode <= 56763){
			$tax = 1.0975;
			return $tax;
}	
//missouri
if($zipcode >= 63001 && $zipcode <= 65899){
			$tax = 1.0975;
			return $tax;
}	
//mississippi
if($zipcode >= 38601 && $zipcode <= 39776){
			$tax = 1.0975;
			return $tax;
}	
//montana
if($zipcode >= 59001 && $zipcode <= 59937){
			$tax = 1.0975;
			return $tax;
}	
//north carolina
if($zipcode >= 27006 && $zipcode <= 28909){
			$tax = 1.0975;
			return $tax;
}	
//north dakota
if($zipcode >= 58001 && $zipcode <= 58856){
			$tax = 1.0975;
			return $tax;
}	
//nebraska
if($zipcode >= 68001 && $zipcode <= 69367){
			$tax = 1.0975;
			return $tax;
}	
//new hampshire
if($zipcode >= 3031 && $zipcode <= 3897){
			$tax = 1.0975;
			return $tax;
}	
//new jersey
if($zipcode >= 7001 && $zipcode <= 8989){
			$tax = 1.0975;
			return $tax;
}	
//new mexico
if($zipcode >= 87001 && $zipcode <= 88441){
			$tax = 1.0975;
			return $tax;
}	
//nevada
if($zipcode >= 88901 && $zipcode <= 89883){
			$tax = 1.0975;
			return $tax;
}	
//new york FISHERS ISLAND
if($zipcode >= 6390 && $zipcode <= 6390){
			$tax = 1.0975;
			return $tax;
}	
//new york
if($zipcode >= 10001 && $zipcode <= 14975){
			$tax = 1.0975;
			return $tax;
}	
//ohio
if($zipcode >= 43001 && $zipcode <= 45999){
			$tax = 1.0975;
			return $tax;
}	
//oklahoma
if($zipcode >= 73001 && $zipcode <= 74966){
			$tax = 1.0975;
			return $tax;
}	
//oregon
if($zipcode >= 97001 && $zipcode <= 97920){
			$tax = 1.0975;
			return $tax;
}	
//pennsylvania
if($zipcode >= 15001 && $zipcode <= 19640){
			$tax = 1.0975;
			return $tax;
}	
//Rhode Island
if($zipcode >= 2801 && $zipcode <= 2940){
			$tax = 1.0975;
			return $tax;
}	
//South Carolina
if($zipcode >= 29001 && $zipcode <= 29948){
			$tax = 1.0975;
			return $tax;
}	
//South dakota
if($zipcode >= 57001 && $zipcode <= 57799){
			$tax = 1.0975;
			return $tax;
}	
//Texas AUSTIN
if($zipcode >= 73301 && $zipcode <= 73301){
			$tax = 1.0975;
			return $tax;
}	
//Texas
if($zipcode >= 75001 && $zipcode <= 79999){
			$tax = 1.0975;
			return $tax;
}	
//Texas EL PASO
if($zipcode >= 88510 && $zipcode <= 88589){
			$tax = 1.0975;
			return $tax;
}	
//utah
if($zipcode >= 84001 && $zipcode <= 84784){
			$tax = 1.0975;
			return $tax;
}	
//virginia
if($zipcode >= 20040 && $zipcode <= 24658){
			$tax = 1.0975;
			return $tax;
}	
//vermont
if($zipcode >= 5001 && $zipcode <= 5907){
			$tax = 1.0975;
			return $tax;
}	
//Washington
if($zipcode >= 98001 && $zipcode <= 99403){
			$tax = 1.0975;
			return $tax;
}	
//Wisconsin
if($zipcode >= 53001 && $zipcode <= 54990){
			$tax = 1.0975;
			return $tax;
}	
//West Virginia
if($zipcode >= 24701 && $zipcode <= 26886){
			$tax = 1.0975;
			return $tax;
}	
//Wyoming
if($zipcode >= 82001 && $zipcode <= 83128){
			$tax = 1.0975;
			return $tax;
}	

}																	

?>