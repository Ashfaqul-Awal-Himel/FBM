<?php
session_start();
require 'db.php';

if (isset($_SESSION['user'])) {
    $conn->query("
        INSERT INTO activity_log (user, action)
        VALUES ('{$_SESSION['user']}', 'Logged out')
    ");
}

session_destroy();
header("Location: login.php");
