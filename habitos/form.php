<?php

require_once __DIR__ . '/../includes/auth.php';
$usuario = requer_login();
$pdo = db();

$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
$nome = '';
$dias = [0, 1, 2, 3, 4, 5, 6];
$erros = [];

if ($id > 0) {
    $st = $pdo->prepare('SELECT nome, dias_semana FROM habitos WHERE id = ? AND usuario_id = ?');
    $st->execute([$id, $usuario['id']]);
    $h = $st->fetch();
    if (!$h) {
        flash('erro', 'Hábito não encontrado.');
        redirecionar('habitos/listar.php');
    }
    $nome = $h['nome'];
    $dias = array_map('intval', explode(',', $h['dias_semana']));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $nome = trim($_POST['nome'] ?? '');


    $dias = [];
    foreach ((array)($_POST['dias'] ?? []) as $d) {
        if (is_scalar($d) && ctype_digit((string)$d) && (int)$d >= 0 && (int)$d <= 6) {
            $dias[] = (int)$d;
        }
    }
    $dias = array_values(array_unique($dias));
    sort($dias);

    if ($nome === '' || mb_strlen($nome) > 100) {
        $erros[] = 'Informe o nome do hábito (até 100 caracteres).';
    }
    if (!$dias) {
        $erros[] = 'Escolha pelo menos um dia da semana.';
    }

    if (!$erros) {
        $csv = implode(',', $dias);
        if ($id > 0) {
            $pdo->prepare('UPDATE habitos SET nome = ?, dias_semana = ? WHERE id = ? AND usuario_id = ?')
                ->execute([$nome, $csv, $id, $usuario['id']]);
            flash('sucesso', 'Hábito atualizado.');
        } else {
            $pdo->prepare('INSERT INTO habitos (usuario_id, nome, dias_semana) VALUES (?, ?, ?)')
                ->execute([$usuario['id'], $nome, $csv]);
            flash('sucesso', 'Hábito cadastrado.');
        }
        redirecionar('habitos/listar.php');
    }
}

$titulo = $id > 0 ? 'Editar hábito' : 'Novo hábito';
require __DIR__ . '/../includes/header.php';
?>
<section class="card card-estreito">
  <h1><?= e($titulo) ?></h1>
  <?php foreach ($erros as $m): ?><div class="alerta alerta-erro"><?= e($m) ?></div><?php endforeach; ?>
  <form method="post" data-validar novalidate>
    <?= csrf_campo() ?>
    <input type="hidden" name="id" value="<?= $id ?>">
    <label>Nome do hábito
      <input type="text" name="nome" value="<?= e($nome) ?>" required maxlength="100" placeholder="Ex.: Ler 10 páginas">
    </label>
    <fieldset data-min-check="1">
      <legend>Dias da semana</legend>
      <div class="dias">
        <?php foreach (DIAS_SEMANA as $n => $rotulo): ?>
          <label class="dia"><input type="checkbox" name="dias[]" value="<?= $n ?>" <?= in_array($n, $dias, true) ? 'checked' : '' ?>> <?= $rotulo ?></label>
        <?php endforeach; ?>
      </div>
    </fieldset>
    <div class="acoes-form">
      <button class="btn" type="submit">Salvar</button>
      <a class="btn btn-claro" href="<?= url('habitos/listar.php') ?>">Cancelar</a>
    </div>
  </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
