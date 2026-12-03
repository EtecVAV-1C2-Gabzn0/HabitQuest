<?php

require_once __DIR__ . '/../includes/auth.php';
$usuario = requer_login();
exigir_post();

$pdo = db();
$habitoId = filter_input(INPUT_POST, 'habito_id', FILTER_VALIDATE_INT);
$hoje = date('Y-m-d');
$ontem = date('Y-m-d', strtotime('-1 day'));

try {
    $pdo->beginTransaction();

    
    $st = $pdo->prepare('SELECT id, streak_atual, ultima_conclusao, dias_semana
                           FROM habitos WHERE id = ? AND usuario_id = ? FOR UPDATE');
    $st->execute([$habitoId, $usuario['id']]);
    $h = $st->fetch();

    if (!$h || !in_array((string)date('w'), explode(',', $h['dias_semana']), true)) {
        $pdo->rollBack();
        flash('erro', 'Hábito inválido para hoje.');
        redirecionar('dashboard.php');
    }
    if ($h['ultima_conclusao'] === $hoje) {
        $pdo->rollBack();
        flash('info', 'Esse hábito já foi concluído hoje.');
        redirecionar('dashboard.php');
    }

    $novoStreak = ($h['ultima_conclusao'] === $ontem) ? $h['streak_atual'] + 1 : 1;

    $pdo->prepare('INSERT INTO conclusoes (habito_id, data) VALUES (?, ?)')->execute([$h['id'], $hoje]);
    $pdo->prepare('UPDATE habitos SET streak_atual = ?, ultima_conclusao = ? WHERE id = ?')
        ->execute([$novoStreak, $hoje, $h['id']]);
    $pdo->prepare('UPDATE usuarios SET xp = xp + ?, moedas = moedas + ? WHERE id = ?')
        ->execute([XP_POR_HABITO, MOEDAS_POR_HABITO, $usuario['id']]);

   // se streak >= streak_necessario, libera a medalha (IGNORE = só 1 vez)
    $ins = $pdo->prepare('INSERT IGNORE INTO usuario_medalhas (usuario_id, medalha_id, habito_id, conquistada_em)
                          SELECT ?, id, ?, ? FROM medalhas WHERE streak_necessario <= ?');
    $ins->execute([$usuario['id'], $h['id'], $hoje, $novoStreak]);
    $novasMedalhas = $ins->rowCount();

    $pdo->commit();

    flash('sucesso', 'Missão cumprida! +' . XP_POR_HABITO . ' XP e +' . MOEDAS_POR_HABITO . ' moedas.');
    if ($novasMedalhas > 0) {
        flash('sucesso', '🏅 Nova medalha desbloqueada! Veja no seu perfil.');
    }
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('concluir.php: ' . $ex->getMessage());
    flash('erro', 'Não foi possível concluir o hábito.');
}
redirecionar('dashboard.php');
