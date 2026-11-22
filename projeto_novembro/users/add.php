<?php
include 'function.php';
add();
include HEADER_TEMPLATE;
?>
<header class="re-page-head"><h2>Novo Usuário</h2></header>
<form action="add.php" method="post" class="re-card">
    <div class="mb-3"><label class="form-label">Nome</label>
        <input type="text" class="form-control" name="user[name]" required></div>
    <div class="mb-3"><label class="form-label">Login</label>
        <input type="text" class="form-control" name="user[login]" required></div>
    <div class="mb-3"><label class="form-label">Senha</label>
        <input type="password" class="form-control" name="user[password]" required></div>
    <div class="mb-3"><label class="form-label">Perfil</label>
        <select class="form-select" name="user[role]">
            <option value="user">Usuário</option>
            <option value="admin">Admin</option>
        </select></div>
    <button type="submit" class="btn btn-re">Salvar</button>
    <a href="index.php" class="btn btn-re-outline">Cancelar</a>
</form>
<?php include FOOTER_TEMPLATE; ?>