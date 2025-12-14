<?php

$scriptPath = $_SERVER['SCRIPT_NAME'];

$scriptName = basename($scriptPath);

$projectName = basename(dirname($scriptPath));

echo "Project Name: " . $projectName . "<br>";
echo "Script Name: " . $scriptName;

?>
