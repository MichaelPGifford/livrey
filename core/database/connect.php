<?php
$connect_error = 'Sorry, we\'re experiencing connection problems.';
mysql_connect('localhost', 'DB_USER', 'DB_PASSWORD') or die($connect_error);
mysql_select_db('DB_NAME') or die($connect_error);
?>
