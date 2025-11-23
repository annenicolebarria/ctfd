<?php
session_start();
include("database-connection.php");

if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];
    unset($_SESSION['email']);
    unset($_SESSION['id']);
    session_destroy();
    header("Location: ../");
    exit;
} else {
    header("Location: ../");
    exit;
}
