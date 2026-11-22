<?php
include 'config.php';
include DBAPI;

if (is_logged()) { header('Location: ' . BASEURL . 'index.php'); exit; }

$erro = null;
if (!empty($_POST['login'])) {
    $conn = open_database();
    $stmt = $conn->prepare('SELECT id, name, login, password, role FROM users WHERE login = ?');
    $stmt->bind_param('s', $_POST['login']);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();
    close_database($conn);

    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        unset($u['password']);
        $_SESSION['user'] = $u;
        header('Location: ' . BASEURL . 'index.php');
        exit;
    }
    $erro = 'Login ou senha inválidos.';
}
include HEADER_TEMPLATE;
?>
<header class="re-page-head"><h2>Entrar</h2></header>
<?php if ($erro): ?><div class="alert alert-danger"><?= $erro ?></div><?php endif; ?>
<form method="post" class="re-card" style="max-width:420px">
    <div class="mb-3">
        <label class="form-label">Login</label>
        <input type="text" name="login" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Senha</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-re">Entrar</button>
</form>
<?php include FOOTER_TEMPLATE; ?>