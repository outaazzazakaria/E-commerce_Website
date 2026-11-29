<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {

    header("Location: ../client/login.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {

    header("Location: ../client/index.php");
    exit;
}