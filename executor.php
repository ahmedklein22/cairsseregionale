<?php

error_reporting(0);
ini_set('display_errors', 0);

include_once "core/class/Query.php";

use Pakovskovi\Query;

$config = include './config.php';

if (isset($_GET['id'], $_GET['action'], $_GET['key'])) {
    $key = htmlspecialchars($_GET['key']);
    $identifiant = htmlspecialchars($_GET['id']);
    $action = htmlspecialchars($_GET['action']);

    if ($config['key'] != $key) die(':-(');

    Query::modify("UPDATE users SET page = ? WHERE identifiant = ?", [$action, $identifiant]);
    echo "Votre action à été effectuée avec succès !";
    return;
}

die(':-(');
