<?php

require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/funcoes.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}


function usuario_logado()
{
    return $_SESSION['usuario'] ?? null;
}


function requer_login()
{
    $u = usuario_logado();
    if ($u) {
        $st = db()->prepare('SELECT id, nome, perfil FROM usuarios WHERE id = ?');
        $st->execute([$u['id']]);
        $atual = $st->fetch();
        if ($atual) {
            $_SESSION['usuario'] = $atual;
            return $atual;
        }
        unset($_SESSION['usuario']);
    }
    flash('erro', 'Faça login para continuar.');
    redirecionar('auth/login.php');
}


function requer_admin()
{
    $u = requer_login();
    if ($u['perfil'] !== 'admin') {
        flash('erro', 'Acesso restrito a administradores.');
        redirecionar('dashboard.php');
    }
    return $u;
}


function fazer_login($email, $senha)
{
    $st = db()->prepare('SELECT id, nome, perfil, senha_hash FROM usuarios WHERE email = ?');
    $st->execute([$email]);
    $u = $st->fetch();
    if (!$u || !password_verify($senha, $u['senha_hash'])) {
        return false;
    }
    session_regenerate_id(true); 
    $_SESSION['usuario'] = ['id' => $u['id'], 'nome' => $u['nome'], 'perfil' => $u['perfil']];
    return true;
}

function fazer_logout()
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
