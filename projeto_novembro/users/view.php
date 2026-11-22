<?php
include 'function.php';
view($_GET['id'] ?? null);
include HEADER_TEMPLATE;
?>
<header class="re-page-head">
    <h2><?= htmlspecialchars($user['name']) ?></h2>
    <div>
        <a href="edit.php?id=<?= $user['id'] ?>" class="btn btn-re">Editar</a>
        <a href="index.php" class="btn btn-re-outline">Voltar</a>
    </div>
</header>
<div class="re-card">
    <dl class="row mb-0">
        <dt class="col-sm-3">Login</dt><dd class="col-sm-9"><?= htmlspecialchars($user['login']) ?></dd>
        <dt class="col-sm-3">Perfil</dt><dd class="col-sm-9"><?= $user['role'] ?></dd>
        <dt class="col-sm-3">Cadastro</dt><dd class="col-sm-9"><?= $user['created'] ?></dd>
        <dt class="col-sm-3">Atualização</dt><dd class="col-sm-9"><?= $user['modified'] ?></dd>
    </dl>
</div>
<?php include FOOTER_TEMPLATE; ?>