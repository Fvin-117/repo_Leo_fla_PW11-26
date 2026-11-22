<?php
function is_logged() {
    return !empty($_SESSION['user']);
}

function is_admin() {
    return is_logged() && $_SESSION['user']['role'] === 'admin';
}

function require_login() {
    if (!is_logged()) {
        $_SESSION['message'] = 'Faça login para continuar.';
        $_SESSION['type'] = 'warning';
        header('Location: ' . BASEURL . 'login.php');
        exit;
    }
}

function require_admin() {
    require_login();
    if (!is_admin()) {
        $_SESSION['message'] = 'Acesso negado.';
        $_SESSION['type'] = 'danger';
        header('Location: ' . BASEURL . 'index.php');
        exit;
    }
}