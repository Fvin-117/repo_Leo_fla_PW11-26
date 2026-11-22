<?php
ob_start();
include('../config.php');
include(DBAPI);
require_admin();

$users = null;
$user = null;

function now_sp() {
    return (new DateTime('now', new DateTimeZone('America/Sao_Paulo')))->format('Y-m-d H:i:s');
}

function index() {
    global $users;
    $users = find_all('users');
}

function view($id = null) {
    global $user;
    if (!$id) { header('location: index.php'); exit; }
    $user = find('users', $id);
    if (!$user) { header('location: index.php'); exit; }
}

function add() {
    if (!empty($_POST['user'])) {
        $u = $_POST['user'];
        if (trim($u['password'] ?? '') === '') {
            $_SESSION['message'] = 'Informe a senha.';
            $_SESSION['type'] = 'danger';
            return;
        }
        if (!in_array($u['role'] ?? '', ['admin', 'user'])) $u['role'] = 'user';
        $u['password'] = password_hash($u['password'], PASSWORD_DEFAULT);
        $u['created'] = $u['modified'] = now_sp();
        save('users', $u);
        header('location: index.php');
        exit;
    }
}

function edit() {
    global $user;
    if (!isset($_GET['id'])) { header('location: index.php'); exit; }
    $id = (int)$_GET['id'];

    if (isset($_POST['user'])) {
        $u = $_POST['user'];
        if (!in_array($u['role'] ?? '', ['admin', 'user'])) $u['role'] = 'user';
        if ($id === (int)$_SESSION['user']['id']) $u['role'] = $_SESSION['user']['role'];
        if (trim($u['password'] ?? '') === '') unset($u['password']);
        else $u['password'] = password_hash($u['password'], PASSWORD_DEFAULT);
        $u['modified'] = now_sp();
        update('users', $id, $u);
        header('location: index.php');
        exit;
    }
    $user = find('users', $id);
    if (!$user) { header('location: index.php'); exit; }
}

function delete($id = null) {
    if ((int)$id === (int)$_SESSION['user']['id']) {
        $_SESSION['message'] = 'Você não pode excluir o seu próprio usuário.';
        $_SESSION['type'] = 'danger';
    } else {
        remove('users', $id);
    }
    header('location: index.php');
    exit;
}