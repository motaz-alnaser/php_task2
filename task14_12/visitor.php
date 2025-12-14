<?php
session_start();

$file = "visitors.txt";

if (!file_exists($file)) {
    file_put_contents($file, 0);
}

if (!isset($_SESSION['visited'])) {
    $_SESSION['visited'] = true;

    $visitors = (int) file_get_contents($file);

    $visitors++;

    file_put_contents($file, $visitors);
}

$visitors = file_get_contents($file);
?>

<!DOCTYPE html>
<html>
<head>
