<?php

session_start();
$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

$_SESSION['role'] = $role;

if ($role == "admin") {
header ('location: admin.php');
}
else {header ('location: user.php');
}

?>


