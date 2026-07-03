<?php
function email($to, $subject, $body) {
	mail($to, $subject, $body, 'From: hello@livrey.com');
}

function logged_in_redirect() {
	if (logged_in() === true) {
		echo("<script>location.href = 'http://livrey.com/store.php';</script>");
	}
}

function protect_page() {
	if (logged_in() === false) {
		echo("<script>location.href = 'http://livrey.com/protected.php';</script>");
	}
}

function admin_protect() {
	global $user_data;
	if (has_access($user_data['user_id'], 1) === false) {
		echo("<script>location.href = 'http://livrey.com/index.php';</script>");
	}
}

function array_sanitize(&$item) {
	$item = htmlentities(strip_tags(mysql_real_escape_string($item)));
}

function sanitize($data) {
	return htmlentities(strip_tags(mysql_real_escape_string($data)));
}

function output_errors($errors) {
	return '<ul><li>' . implode('</li><li>', $errors) . '</li></ul>';
}
?>