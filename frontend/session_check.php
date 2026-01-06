<?php
session_start();

if (!isset($_SESSION['logedin']) || $_SESSION['logedin'] !== true) { 
    header("Location: ../frontend/auth/login.php");
    exit();
}
?>
