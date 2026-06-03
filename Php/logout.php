<?php
//database Connectivity
include_once "../Php/db.php";

//Session id
if (isset($_SESSION['userid'])) {
	unset($_SESSION['userid']);
}

//Session Username
if (isset($_SESSION['username'])) {
	unset($_SESSION['username']);
}

//header to login.php
header("Location: Login.php")
?>
