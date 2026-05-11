<?php

session_start();

function login($id, $username) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_id'] = $id;
    $_SESSION['admin_username'] = $username;
}

function apakahAdminSudahLogin() {
    if (isset($_SESSION['admin_logged_in'])) {
        return true;
    } else {
        return false;
    }
}

function logout() {
    $_SESSION = [];
    session_unset();
    unset($_SESSION);
    session_destroy();
}