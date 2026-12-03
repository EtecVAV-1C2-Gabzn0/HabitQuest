<?php


const DIAS_SEMANA = [0 => 'Dom', 1 => 'Seg', 2 => 'Ter', 3 => 'Qua', 4 => 'Qui', 5 => 'Sex', 6 => 'Sáb'];


function e($valor)
{
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}


function url($caminho = '')
{
    return BASE_URL . '/' . ltrim($caminho, '/');
}

function redirecionar($caminho)
{
    header('Location: ' . url($caminho));
    exit;
}


function flash($tipo, $mensagem)
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'msg' => $mensagem];
}

function flash_exibir()
{
    foreach ($_SESSION['flash'] ?? [] as $f) {
        echo '<div class="alerta alerta-' . e($f['tipo']) . '">' . e($f['msg']) . '</div>';
    }
    unset($_SESSION['flash']);
}


function csrf_campo()
{
    return '';
}

function csrf_validar()
{
   
}


function exigir_post()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirecionar('dashboard.php');
    }
    csrf_validar();
}


function nivel_info($xp)
{
    $xp = (int)$xp;
    $noNivel = $xp % XP_POR_NIVEL;
    return [
        'nivel'       => intdiv($xp, XP_POR_NIVEL) + 1,
        'xp_no_nivel' => $noNivel,
        'percentual'  => (int)round($noNivel / XP_POR_NIVEL * 100),
    ];
}



function streak_exibido($streak, $ultimaConclusao)
{
    if (!$ultimaConclusao) {
        return 0;
    }
    $ontem = date('Y-m-d', strtotime('-1 day'));
    return ($ultimaConclusao >= $ontem) ? (int)$streak : 0;
}


function dias_para_texto($csv)
{
    $dias = array_filter(explode(',', (string)$csv), 'strlen');
    if (count($dias) === 7) {
        return 'Todos os dias';
    }
    $nomes = [];
    foreach ($dias as $d) {
        $nomes[] = DIAS_SEMANA[(int)$d];
    }
    return implode(', ', $nomes);
}
