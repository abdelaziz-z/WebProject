<?php
session_start();


header("Pragma: no-cache");

function require_role(array $roles) {
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $roles, true)) {
        header("Location: login.php");
        exit;
    }
}