<?php

require_once __DIR__ . '/../includes/auth.php';
$usuario = requer_login();

$st = db()->prepare('SELECT id, nome, dias_semana, streak_atual, ultima_conclusao
                       FROM habitos WHERE usuario_id = ? ORDER BY nome');
$st->execute([$usuario['id']]);
$habitos = $st->fetchAll();

$titulo = 'Meus hábitos';
require __DIR__ . '/../includes/header.php';
?>
<section class="card">
  <div class="cabecalho-pagina">
    <h1>Meus hábitos</h1>
    <a class="btn" href="<?= url('habitos/form.php') ?>">+ Novo hábito</a>
  </div>
  <?php if (!$habitos): ?>
    <p>Você ainda não cadastrou hábitos.</p>
  <?php else: ?>
  <div class="tabela-rolagem">
    <table>
      <thead><tr><th>Hábito</th><th>Dias</th><th>Sequência</th><th>Ações</th></tr></thead>
      <tbody>
      <?php foreach ($habitos as $h): ?>
        <tr>
          <td><?= e($h['nome']) ?></td>
          <td><?= e(dias_para_texto($h['dias_semana'])) ?></td>
          <td>🔥 <?= streak_exibido($h['streak_atual'], $h['ultima_conclusao']) ?></td>
          <td class="acoes">
            <a class="btn btn-pequeno btn-claro" href="<?= url('habitos/form.php?id=' . (int)$h['id']) ?>">Editar</a>
            <form method="post" action="<?= url('habitos/excluir.php') ?>"
                  onsubmit="return confirm('Excluir este hábito e seu histórico?')">
              <?= csrf_campo() ?>
              <input type="hidden" name="id" value="<?= (int)$h['id'] ?>">
              <button class="btn btn-pequeno btn-perigo" type="submit">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
