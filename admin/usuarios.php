<?php

require_once __DIR__ . '/../includes/auth.php';
$admin = requer_admin();

$usuarios = db()->query('SELECT id, nome, email, perfil, xp, moedas FROM usuarios ORDER BY nome')->fetchAll();

$titulo = 'Usuários';
require __DIR__ . '/../includes/header.php';
?>
<section class="card">
  <div class="cabecalho-pagina">
    <h1>Usuários</h1>
    <a class="btn" href="<?= url('admin/usuario_form.php') ?>">+ Novo usuário</a>
  </div>
  <div class="tabela-rolagem">
    <table>
      <thead><tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th>XP</th><th>Ações</th></tr></thead>
      <tbody>
      <?php foreach ($usuarios as $u): ?>
        <tr>
          <td><?= e($u['nome']) ?></td>
          <td><?= e($u['email']) ?></td>
          <td><?= e($u['perfil']) ?></td>
          <td><?= (int)$u['xp'] ?></td>
          <td class="acoes">
            <a class="btn btn-pequeno btn-claro" href="<?= url('admin/usuario_form.php?id=' . (int)$u['id']) ?>">Editar</a>
            <?php if ((int)$u['id'] !== (int)$admin['id']): ?>
            <form method="post" action="<?= url('admin/usuario_excluir.php') ?>"
                  onsubmit="return confirm('Excluir este usuário e todos os seus dados?')">
              <?= csrf_campo() ?>
              <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
              <button class="btn btn-pequeno btn-perigo" type="submit">Excluir</button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
