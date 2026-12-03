<?php

require_once __DIR__ . '/../includes/auth.php';
$usuario = requer_login();
$pdo = db();

$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
$nome = '';
$custo = '';
$erros = [];

if ($id > 0) {
    $st = $pdo->prepare('SELECT nome, custo_moedas FROM recompensas WHERE id = ? AND usuario_id = ?');
    $st->execute([$id, $usuario['id']]);
    $r = $st->fetch();
    if (!$r) {
        flash('erro', 'Recompensa não encontrada.');
        redirecionar('recompensas/index.php');
    }
    $nome = $r['nome'];
    $custo = $r['custo_moedas'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $nome = trim($_POST['nome'] ?? '');
    $custo = trim($_POST['custo'] ?? '');
    if ($nome === '' || mb_strlen($nome) > 100) {
        $erros[] = 'Informe o nome da recompensa (até 100 caracteres).';
    }
    $custoNum = filter_var($custo, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100000]]);
    if ($custoNum === false) {
        $erros[] = 'O custo deve ser um número inteiro entre 1 e 100000.';
    }
    if (!$erros) {
        if ($id > 0) {
            $pdo->prepare('UPDATE recompensas SET nome = ?, custo_moedas = ? WHERE id = ? AND usuario_id = ?')
                ->execute([$nome, $custoNum, $id, $usuario['id']]);
            flash('sucesso', 'Recompensa atualizada.');
        } else {
            $pdo->prepare('INSERT INTO recompensas (usuario_id, nome, custo_moedas) VALUES (?, ?, ?)')
                ->execute([$usuario['id'], $nome, $custoNum]);
            flash('sucesso', 'Recompensa cadastrada.');
        }
        redirecionar('recompensas/index.php');
    }
}

$titulo = $id > 0 ? 'Editar recompensa' : 'Nova recompensa';
require __DIR__ . '/../includes/header.php';
?>
<section class="card card-estreito">
  <h1><?= e($titulo) ?></h1>
  <?php foreach ($erros as $m): ?><div class="alerta alerta-erro"><?= e($m) ?></div><?php endforeach; ?>
  <form method="post" data-validar novalidate>
    <?= csrf_campo() ?>
    <input type="hidden" name="id" value="<?= $id ?>">
    <label>Prêmio
      <input type="text" name="nome" value="<?= e($nome) ?>" required maxlength="100" placeholder="Ex.: Assistir a 1 episódio de série">
    </label>
    <label>Custo (moedas)
      <input type="number" name="custo" value="<?= e($custo) ?>" required min="1" max="100000" step="1">
    </label>
    <div class="acoes-form">
      <button class="btn" type="submit">Salvar</button>
      <a class="btn btn-claro" href="<?= url('recompensas/index.php') ?>">Cancelar</a>
    </div>
  </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
