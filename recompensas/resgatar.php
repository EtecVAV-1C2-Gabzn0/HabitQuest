<?php

require_once __DIR__ . '/../includes/auth.php';
$usuario = requer_login();
exigir_post();

$pdo = db();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

try {
    $pdo->beginTransaction();

    $st = $pdo->prepare('SELECT nome, custo_moedas FROM recompensas WHERE id = ? AND usuario_id = ?');
    $st->execute([$id, $usuario['id']]);
    $r = $st->fetch();

    $st = $pdo->prepare('SELECT moedas FROM usuarios WHERE id = ? FOR UPDATE'); 
    $st->execute([$usuario['id']]);
    $moedas = (int)$st->fetchColumn();

    if (!$r) {
        $pdo->rollBack();
        flash('erro', 'Recompensa não encontrada.');
    } elseif ($moedas < $r['custo_moedas']) {
        $pdo->rollBack();
        flash('erro', 'Moedas insuficientes para resgatar.');
    } else {
        $pdo->prepare('UPDATE usuarios SET moedas = moedas - ? WHERE id = ?')->execute([$r['custo_moedas'], $usuario['id']]);
        $pdo->commit();
        flash('sucesso', '🎉 Resgatado: ' . $r['nome'] . '. Aproveite o seu prêmio!');
    }
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('resgatar.php: ' . $ex->getMessage());
    flash('erro', 'Não foi possível resgatar.');
}
redirecionar('recompensas/index.php');
