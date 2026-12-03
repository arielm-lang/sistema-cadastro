<?php
session_star();

$_SESSION[] = "";

session_destroy();

header("Location: login.php");
exit;
?>