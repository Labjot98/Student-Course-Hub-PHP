<?php
session_start();

// to unset all the session variables
$_SESSION = array();

// destroying the sessions
session_destroy();

// redirecting to the index page
header("Location: index.php");
exit;
