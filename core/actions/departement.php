<?php

error_reporting(0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['departement'])) {
    $_SESSION['departement'] = $_POST['departement'];
    header('Location: ../../login.php');
}