<?php

error_reporting(0);
ini_set('display_errors', 0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "core/class/Redirector.php";

use Pakovskovi\Redirector;

$redirectionUrl = Redirector::getRedirectionUrl($_SESSION['identifiant']);
echo $redirectionUrl;
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest')
    echo $redirectionUrl;
