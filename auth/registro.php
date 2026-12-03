<?php

require_once __DIR__ . '/../includes/auth.php';

if (usuario_logado()) {
    redirecionar('dashboard.php');
}

$nome = '';
$email = '';
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirma = $_POST['confirma'] ?? '';

    if ($nome === '' || mb_strlen($nome) > 100) {
        $erros[] = 'Informe o nome (até 100 caracteres).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $erros[] = 'Informe um e-mail válido.';
    }
    if (strlen($senha) < 6) {
        $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
    }
    if ($senha !== $confirma) {
        $erros[] = 'A confirmação de senha não confere.';
    }

    if (!$erros) {
        $st = db()->prepare('SELECT id FROM usuarios WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetch()) {
            $erros[] = 'Já existe uma conta com esse e-mail.';
        }
    }

    if (!$erros) {
        try {
            
            db()->prepare("INSERT INTO usuarios (nome, email, senha_hash, perfil) VALUES (?, ?, ?, 'usuario')")
                ->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);
            fazer_login($email, $senha);
            flash('sucesso', 'Conta criada! Bem-vindo ao HabitQuest.');
            redirecionar('dashboard.php');
        } catch (PDOException $ex) {
            error_log('registro.php: ' . $ex->getMessage());
            $erros[] = 'Não foi possível criar a conta. Tente novamente.';
        }
    }
}

$titulo = 'Criar conta';
require __DIR__ . '/../includes/header.php';
?>
<section class="card card-estreito">
  <h1>Criar conta</h1>
  <?php foreach ($erros as $m): ?><div class="alerta alerta-erro"><?= e($m) ?></div><?php endforeach; ?>
  <form method="post" data-validar novalidate>
    <?= csrf_campo() ?>
    <label>Nome
      <input type="text" name="nome" value="<?= e($nome) ?>" required maxlength="100" autofocus>
    </label>
    <label>E-mail
      <input type="email" name="email" value="<?= e($email) ?>" required maxlength="150">
    </label>
    <label>Senha
      <input type="password" name="senha" required minlength="6">
    </label>
    <label>Confirmar senha
      <input type="password" name="confirma" required minlength="6">
    </label>
    <button class="btn" type="submit">Criar conta</button>
  </form>
  <p>Já tem conta? <a href="<?= url('auth/login.php') ?>">Entrar</a></p>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>