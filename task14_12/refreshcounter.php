<?php
session_start();

if (!isset($_SESSION['counter'])) {
    $_SESSION['counter'] = 1;
} else {
    $_SESSION['counter']++;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Website Counter</title>
</head>
<body>

<h2>Website Counter</h2>

<p>Page refreshed: <strong><?php echo $_SESSION['counter']; ?></strong> times</p>

</body>
</html>
