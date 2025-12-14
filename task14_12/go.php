<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $url = trim($_POST['url']);

    
    if (!preg_match("~^https?://~", $url)) {
        $url = "https://" . $url;
    }

   
    header("Location: $url");
    exit;
}
