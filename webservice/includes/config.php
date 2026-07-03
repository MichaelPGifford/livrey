<?php

$db_host = "DB_HOST";
$db_user="DB_USER";
$db_password = "DB_PASSWORD";
$db_name="DB_NAME";

$connection = mysql_connect($db_host, $db_user, $db_password);
mysql_select_db($db_name, $connection);
       
error_reporting(1);

//define("SITE_PATH","http://conceptioni.com/michael/");


?>