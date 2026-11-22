<?php
include 'function.php';
edit();
include HEADER_TEMPLATE;
?>
<header class="re-page-head"><h2>Editar Usuário #<?= $user['id'] ?></h2></header>
<form action="edit.php?id=<?= $user['id'] ?>" method="post" class="re-card">
    <div class="mb-3"><label class="form-label">Nome</label>
        <input type="text" class="form-control" name="user[name]" value="<?= htmlspecialchars($user['name']) ?>" required></div>
    <div class="mb-3"><label class="form-label">Login</label>
        <input type="text" class="form-control" name="user[login]" value="<?= htmlspecialchars($user['login']) ?>" required></div>
    <div class="mb-3"><label class="form-label">Nova senha (vazio mantém a atual)</label>
        <input type="password" class="form-control" name="user[password]"></div>
    <div class="mb-3"><label class="form-label">Perfil</label>
        <select class="form-select" name="user[role]">
            <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>Usuário</option>
            <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
        </select></div>
    <button type="submit" class="btn btn-re">Salvar</button>
    <a href="index.php" class="btn btn-re-outline">Cancelar</a>
</form>
<?php include FOOTER_TEMPLATE; ?>