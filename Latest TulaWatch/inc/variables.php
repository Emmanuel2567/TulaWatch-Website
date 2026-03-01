<?php
// Home URL
$environment = 'local';

switch ($environment) {
    case 'local':
        $home_url = "http://127.0.0.1/TulaWatch";
        break;
    case 'live':
        $home_url = "https://tulawatch.com";
        break;
}

// Current URL
$current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
?>