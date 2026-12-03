<?php

require_once __DIR__ . '/../includes/auth.php';
$usuario = requer_login();
exigir_post();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$st = db()->prepare('DELETE FROM habitos WHERE id = ? AND usuario_id = ?'); 
$st->execute([$id, $usuario['id']]);
flash($st->rowCount() ? 'sucesso' : 'erro', $st->rowCount() ? 'Hábito excluído.' : 'Hábito não encontrado.');
redirecionar('habitos/listar.php');
