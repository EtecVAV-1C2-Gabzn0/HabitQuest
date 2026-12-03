<?php

require_once __DIR__ . '/../includes/auth.php';
$admin = requer_admin();
exigir_post();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id === (int)$admin['id']) {
    flash('erro', 'Você não pode excluir a sua própria conta.');
} else {
    $st = db()->prepare('DELETE FROM usuarios WHERE id = ?');
    $st->execute([$id]);
    flash($st->rowCount() ? 'sucesso' : 'erro', $st->rowCount() ? 'Usuário excluído.' : 'Usuário não encontrado.');
}
redirecionar('admin/usuarios.php');
