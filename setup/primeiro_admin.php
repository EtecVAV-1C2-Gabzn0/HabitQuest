<?php


require_once __DIR__ . '/../includes/auth.php';
$pdo = db();

$jaExiste = (int)$pdo->query("SELECT COUNT(*) FROM usuarios WHERE perfil = 'admin'")->fetchColumn() > 0;
$erros = [];
$nome = '';
$email = '';

if (!$jaExiste && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    if ($nome === '' || mb_strlen($nome) > 100) {
        $erros[] = 'Informe o nome (até 100 caracteres).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $erros[] = 'Informe um e-mail válido.';
    }
    if (strlen($senha) < 6) {
        $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
    }
    if (!$erros) {
        try {
            $pdo->prepare("INSERT INTO usuarios (nome, email, senha_hash, perfil) VALUES (?, ?, ?, 'admin')")
                ->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);
            flash('sucesso', 'Administrador criado! Faça login.');
            redirecionar('auth/login.php');
        } catch (PDOException $ex) {
            $erros[] = 'Não foi possível criar (e-mail já cadastrado?).';
        }
    }
}

$titulo = 'Criar primeiro admin';
require __DIR__ . '/../includes/header.php';
?>
<section class="card card-estreito">
  <h1>Criar primeiro administrador</h1>
  <?php if ($jaExiste): ?>
    <div class="alerta alerta-info">Já existe um administrador. Esta página está bloqueada. <a href="<?= url('auth/login.php') ?>">Ir para o login</a>.</div>
  <?php else: ?>
    <?php foreach ($erros as $m): ?><div class="alerta alerta-erro"><?= e($m) ?></div><?php endforeach; ?>
    <form method="post" data-validar novalidate>
      <?= csrf_campo() ?>
      <label>Nome <input type="text" name="nome" value="<?= e($nome) ?>" required maxlength="100"></label>
      <label>E-mail <input type="email" name="email" value="<?= e($email) ?>" required maxlength="150"></label>
      <label>Senha <input type="password" name="senha" required minlength="6"></label>
      <button class="btn" type="submit">Criar administrador</button>
    </form>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
