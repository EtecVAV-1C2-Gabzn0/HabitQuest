<?php

require_once __DIR__ . '/../includes/auth.php';
$usuario = requer_login();
$pdo = db();

$st = $pdo->prepare('SELECT moedas FROM usuarios WHERE id = ?');
$st->execute([$usuario['id']]);
$moedas = (int)$st->fetchColumn();

$st = $pdo->prepare('SELECT id, nome, custo_moedas FROM recompensas WHERE usuario_id = ? ORDER BY custo_moedas, nome');
$st->execute([$usuario['id']]);
$recompensas = $st->fetchAll();

$titulo = 'Recompensas';
require __DIR__ . '/../includes/header.php';
?>
<section class="card">
  <div class="cabecalho-pagina">
    <h1>Loja de recompensas <small>🪙 <?= $moedas ?> moedas</small></h1>
    <a class="btn" href="<?= url('recompensas/form.php') ?>">+ Nova recompensa</a>
  </div>
  <?php if (!$recompensas): ?><p>Cadastre um prêmio da vida real para resgatar com suas moedas.</p><?php endif; ?>
  <ul class="lista">
    <?php foreach ($recompensas as $r): ?>
      <li>
        <span><strong><?= e($r['nome']) ?></strong> — 🪙 <?= (int)$r['custo_moedas'] ?></span>
        <span class="acoes">
          <form method="post" action="<?= url('recompensas/resgatar.php') ?>">
            <?= csrf_campo() ?>
            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <button class="btn btn-pequeno" type="submit" <?= $moedas < $r['custo_moedas'] ? 'disabled' : '' ?>>Resgatar</button>
          </form>
          <a class="btn btn-pequeno btn-claro" href="<?= url('recompensas/form.php?id=' . (int)$r['id']) ?>">Editar</a>
          <form method="post" action="<?= url('recompensas/excluir.php') ?>" onsubmit="return confirm('Excluir esta recompensa?')">
            <?= csrf_campo() ?>
            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <button class="btn btn-pequeno btn-perigo" type="submit">Excluir</button>
          </form>
        </span>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
