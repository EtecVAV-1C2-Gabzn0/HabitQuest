<?php

require_once __DIR__ . '/../includes/auth.php';

if (usuario_logado()) {
    redirecionar('dashboard.php');
}

$erro = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    if ($email === '' || $senha === '') {
        $erro = 'Informe e-mail e senha.';
    } elseif (fazer_login($email, $senha)) {
        redirecionar('dashboard.php');
    } else {
        $erro = 'E-mail ou senha incorretos.';
    }
}

$titulo = 'Entrar';
require __DIR__ . '/../includes/header.php';
?>

<section class="card card-estreito">
  <h1>Entrar</h1>
  <?php if ($erro): ?><div class="alerta alerta-erro"><?= e($erro) ?></div><?php endif; ?>
  <form method="post" data-validar novalidate>
    <?= csrf_campo() ?>
    <label>E-mail
      <input type="email" name="email" value="<?= e($email) ?>" required maxlength="150" autofocus>
    </label>
    <label>Senha
      <input type="password" name="senha" required>
    </label>
    <button class="btn" type="submit">Entrar</button>
  </form>
</section>
<p>Não tem conta? <a href="<?= url('auth/registro.php') ?>">Criar conta</a></p>
<?php require __DIR__ . '/../includes/footer.php'; ?>
