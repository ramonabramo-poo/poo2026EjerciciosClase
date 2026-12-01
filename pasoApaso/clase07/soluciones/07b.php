<?php
session_start();

if (!isset($_SESSION['datos'])) {
    $_SESSION['datos'] = [];
}

$_SESSION['datos'][] = $_GET;

var_dump($_SESSION['datos']);
?>