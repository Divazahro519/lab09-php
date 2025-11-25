<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user']) && !empty($_SESSION['user']);
}
?>