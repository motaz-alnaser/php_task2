<!DOCTYPE html>
<html>
<head>
   <title></title>
   <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
</head>
<body>
   
   <?php
   
   if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['name'])) {
      $name = $_POST['name'];
      echo "<h3> Hello $name </h3>";
   }
   ?>
</body>
</html>
