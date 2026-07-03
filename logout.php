<?php
session_start();
session_destroy();

echo("<script>location.href = 'http://livrey.com/index.php';</script>");
?>