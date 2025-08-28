<?php
session_start();

// Redirect if user is not logged in
if (!isset($_SESSION['user_id'], $_SESSION['email'], $_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}
?>