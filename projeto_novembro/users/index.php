<?php
include 'function.php';
index();
include HEADER_TEMPLATE;
?>
<header class="re-page-head">
    <h2>Usuários</h2>
    <a class="btn btn-re" href="add.php">Novo Usuário</a>
</header>

<table class="table table-hover">
    <thead><tr><th>ID</th><th>Nome</th><th>Login</th><th>Perfil</th><th>Opções</th></tr></thead>
    <tbody>
    <?php if ($users): foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['name']) ?></td>
            <td><?= htmlspecialchars($u['login']) ?></td>
            <td><?= $u['role'] ?></td>
            <td>
                <a href="view.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-re-outline">Visualizar</a>
                <a href="edit.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-re">Editar</a>
                <a href="#" class="btn btn-sm btn-re-danger" data-bs-toggle="modal"
                   data-bs-target="#delete-modal" data-customer="<?= $u['id'] ?>">Excluir</a>
            </td>
        </tr>
    <?php endforeach; else: ?>
        <tr><td colspan="5">Nenhum usuário.</td></tr>
    <?php endif; ?>
    </tbody>
</table>

<?php include '../customers/modal.php'; ?>
<?php include FOOTER_TEMPLATE; ?>