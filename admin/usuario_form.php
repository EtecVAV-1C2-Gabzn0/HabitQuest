<?php

require_once __DIR__ . '/../includes/auth.php';
$admin = requer_admin();
$pdo = db();

$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
$u = ['nome' => '', 'email' => '', 'perfil' => 'usuario'];
$erros = [];

if ($id > 0) {
    $st = $pdo->prepare('SELECT nome, email, perfil FROM usuarios WHERE id = ?');
    $st->execute([$id]);
    $u = $st->fetch();
    if (!$u) {
        flash('erro', 'Usuário não encontrado.');
        redirecionar('admin/usuarios.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $u['nome'] = trim($_POST['nome'] ?? '');
    $u['email'] = trim($_POST['email'] ?? '');
    $perfil = $_POST['perfil'] ?? 'usuario';
    $u['perfil'] = in_array($perfil, ['admin', 'usuario'], true) ? $perfil : 'usuario';
    if ($id === (int)$admin['id']) {
        $u['perfil'] = 'admin'; 
    }
    $senha = $_POST['senha'] ?? '';

    if ($u['nome'] === '' || mb_strlen($u['nome']) > 100) {
        $erros[] = 'Informe o nome (até 100 caracteres).';
    }
    if (!filter_var($u['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($u['email']) > 150) {
        $erros[] = 'Informe um e-mail válido.';
    }
    if (($id === 0 || $senha !== '') && strlen($senha) < 6) {
        $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
    }
    if (!$erros) {
        $st = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? AND id <> ?');
        $st->execute([$u['email'], $id]);
        if ($st->fetch()) {
            $erros[] = 'Já existe um usuário com esse e-mail.';
        }
    }

    if (!$erros) {
        if ($id > 0) {
            if ($senha !== '') {
                $pdo->prepare('UPDATE usuarios SET nome=?, email=?, perfil=?, senha_hash=? WHERE id=?')
                    ->execute([$u['nome'], $u['email'], $u['perfil'], password_hash($senha, PASSWORD_DEFAULT), $id]);
            } else {
                $pdo->prepare('UPDATE usuarios SET nome=?, email=?, perfil=? WHERE id=?')
                    ->execute([$u['nome'], $u['email'], $u['perfil'], $id]);
            }
            flash('sucesso', 'Usuário atualizado.');
        } else {
            $pdo->prepare('INSERT INTO usuarios (nome, email, senha_hash, perfil) VALUES (?, ?, ?, ?)')
                ->execute([$u['nome'], $u['email'], password_hash($senha, PASSWORD_DEFAULT), $u['perfil']]);
            flash('sucesso', 'Usuário cadastrado.');
        }
        redirecionar('admin/usuarios.php');
    }
}

$titulo = $id > 0 ? 'Editar usuário' : 'Novo usuário';
require __DIR__ . '/../includes/header.php';
?>
<section class="card card-estreito">
  <h1><?= e($titulo) ?></h1>
  <?php foreach ($erros as $m): ?><div class="alerta alerta-erro"><?= e($m) ?></div><?php endforeach; ?>
  <form method="post" data-validar novalidate>
    <?= csrf_campo() ?>
    <input type="hidden" name="id" value="<?= $id ?>">
    <label>Nome
      <input type="text" name="nome" value="<?= e($u['nome']) ?>" required maxlength="100">
    </label>
    <label>E-mail
      <input type="email" name="email" value="<?= e($u['email']) ?>" required maxlength="150">
    </label>
    <label>Perfil
      <select name="perfil" <?= $id === (int)$admin['id'] ? 'disabled' : '' ?>>
        <option value="usuario" <?= $u['perfil'] === 'usuario' ? 'selected' : '' ?>>Usuário</option>
        <option value="admin" <?= $u['perfil'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
      </select>
    </label>
    <label>Senha <?= $id > 0 ? '(deixe em branco para manter a atual)' : '' ?>
      <input type="password" name="senha" minlength="6" <?= $id > 0 ? '' : 'required' ?>>
    </label>
    <div class="acoes-form">
      <button class="btn" type="submit">Salvar</button>
      <a class="btn btn-claro" href="<?= url('admin/usuarios.php') ?>">Cancelar</a>
    </div>
  </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
