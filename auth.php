<?php
session_start();

// stop the browser from showing a protected page from cache after logout
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");

function require_role(array $roles) {
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $roles, true)) {
        header("Location: login.php");
        exit;
    }
}