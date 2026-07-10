<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login_form.php");
    exit;
}
?>