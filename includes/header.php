<?php
$u = usuario_logado();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo ?? 'HabitQuest') ?> • HabitQuest</title>
  <link rel="stylesheet" href="<?= url('css/estilo.css') ?>">
</head>
<body>
<header class="topo">
  <a class="logo" href="<?= url('index.php') ?>">⚔️ HabitQuest</a>
  <?php if ($u): ?>
  <nav>
    <a href="<?= url('dashboard.php') ?>">Hoje</a>
    <a href="<?= url('habitos/listar.php') ?>">Hábitos</a>
    <a href="<?= url('recompensas/index.php') ?>">Recompensas</a>
    <a href="<?= url('perfil.php') ?>">Perfil</a>
    <?php if ($u['perfil'] === 'admin'): ?>
      <a href="<?= url('admin/usuarios.php') ?>">Usuários</a>
    <?php endif; ?>
    <a href="<?= url('auth/logout.php') ?>">Sair (<?= e($u['nome']) ?>)</a>
  </nav>
  <?php endif; ?>
</header>
<main class="container">
<?php flash_exibir(); ?>
