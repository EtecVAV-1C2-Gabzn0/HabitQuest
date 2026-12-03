<?php

require_once __DIR__ . '/includes/auth.php';
$usuario = requer_login();
$pdo = db();

$hoje = date('Y-m-d');
$diaSemana = (string)date('w'); 

$st = $pdo->prepare('SELECT xp, moedas FROM usuarios WHERE id = ?');
$st->execute([$usuario['id']]);
$conta = $st->fetch();
$nivel = nivel_info($conta['xp']);


$st = $pdo->prepare(
    'SELECT h.id, h.nome, h.streak_atual, h.ultima_conclusao, (c.id IS NOT NULL) AS feito
       FROM habitos h
       LEFT JOIN conclusoes c ON c.habito_id = h.id AND c.data = ?
      WHERE h.usuario_id = ? AND FIND_IN_SET(?, h.dias_semana) > 0
      ORDER BY h.nome'
);
$st->execute([$hoje, $usuario['id'], $diaSemana]);
$habitos = $st->fetchAll();
$feitos = count(array_filter($habitos, function ($h) { return $h['feito']; }));

$titulo = 'Hoje';
require __DIR__ . '/includes/header.php';
?>
<section class="card">
  <div class="linha-status">
    <strong>Nível <?= $nivel['nivel'] ?></strong>
    <span><?= $nivel['xp_no_nivel'] ?> / <?= XP_POR_NIVEL ?> XP</span>
    <span>🪙 <?= (int)$conta['moedas'] ?> moedas</span>
  </div>
  <div class="barra"><div class="barra-preenchida" style="width: <?= $nivel['percentual'] ?>%"></div></div>
</section>

<section class="card">
  <h1>Missões de hoje <small>(<?= $feitos ?>/<?= count($habitos) ?>)</small></h1>
  <?php if (!$habitos): ?>
    <p>Nenhum hábito para hoje. <a href="<?= url('habitos/form.php') ?>">Cadastre um hábito</a>.</p>
  <?php endif; ?>
  <ul class="lista">
    <?php foreach ($habitos as $h): ?>
      <li class="<?= $h['feito'] ? 'feito' : '' ?>">
        <form method="post" action="<?= url('habitos/concluir.php') ?>">
          <?= csrf_campo() ?>
          <input type="hidden" name="habito_id" value="<?= (int)$h['id'] ?>">
          <label class="check">
            <input type="checkbox" <?= $h['feito'] ? 'checked disabled' : 'onchange="this.form.submit()"' ?>>
            <span><?= e($h['nome']) ?></span>
          </label>
          <span class="streak">🔥 <?= streak_exibido($h['streak_atual'], $h['ultima_conclusao']) ?> dia(s)</span>
          <noscript><button class="btn btn-pequeno" type="submit">Concluir</button></noscript>
        </form>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
