<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Result</title>
</head>
<body>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    echo "<h3>Data sent using POST</h3>";

    $email = $_POST['email'];
    $password = $_POST['password'];

} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {

    echo "<h3>Data sent using GET</h3>";

    $email = $_GET['email'];
    $password = $_GET['password'];

}

echo "Email: " . htmlspecialchars($email) . "<br>";
echo "Password: " . htmlspecialchars($password);

?>

</body>
</html>
