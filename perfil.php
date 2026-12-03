<?php

require_once __DIR__ . '/includes/auth.php';
$usuario = requer_login();
$pdo = db();

$st = $pdo->prepare('SELECT nome, email, xp, moedas FROM usuarios WHERE id = ?');
$st->execute([$usuario['id']]);
$conta = $st->fetch();
$nivel = nivel_info($conta['xp']);

$st = $pdo->prepare('SELECT m.nome, m.descricao, um.conquistada_em
                       FROM medalhas m
                       LEFT JOIN usuario_medalhas um ON um.medalha_id = m.id AND um.usuario_id = ?
                      ORDER BY m.streak_necessario');
$st->execute([$usuario['id']]);
$medalhas = $st->fetchAll();

$titulo = 'Perfil';
require __DIR__ . '/includes/header.php';
?>
<section class="card">
  <h1><?= e($conta['nome']) ?></h1>
  <p><?= e($conta['email']) ?></p>
  <p><strong>Nível <?= $nivel['nivel'] ?></strong> · <?= (int)$conta['xp'] ?> XP no total · 🪙 <?= (int)$conta['moedas'] ?> moedas</p>
  <div class="barra"><div class="barra-preenchida" style="width: <?= $nivel['percentual'] ?>%"></div></div>
</section>

<section class="card">
  <h2>Medalhas e conquistas</h2>
  <div class="medalhas">
    <?php foreach ($medalhas as $m): ?>
      <div class="medalha <?= $m['conquistada_em'] ? 'conquistada' : 'bloqueada' ?>">
        <span class="icone">🏅</span>
        <strong><?= e($m['nome']) ?></strong>
        <small><?= e($m['descricao']) ?></small>
        <?php if ($m['conquistada_em']): ?>
          <small>Conquistada em <?= e(date('d/m/Y', strtotime($m['conquistada_em']))) ?></small>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
