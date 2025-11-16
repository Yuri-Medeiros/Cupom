<?php

//Importa arquivos em /lib e config/db.php
require_once __DIR__ . '/config/init.php';
if (!empty($_SESSION['user'])) redirect('index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doc = only_digits($_POST['doc'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $tipo = $_POST['tipo'] ?? 'associado';
    $ok = login_user($pdo, $doc, $senha, $tipo);
    if ($ok) {
        if ($tipo === 'associado') redirect('associado/dashboard.php');
        else redirect('comerciante/dashboard.php');
    } else {
        flash('error', 'Credenciais inválidas.');
    }
}
//Renderiza o header
render_header('Login');

?>
<div class="row">
  <div class="col-md-6">
    <h2>Entrar</h2>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Perfil</label><br>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="tipo" value="associado" checked>
          <label class="form-check-label">Associado (CPF)</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="tipo" value="comerciante">
          <label class="form-check-label">Comerciante (CNPJ)</label>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">CPF/CNPJ</label>
        <input name="doc" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Senha</label>
        <input name="senha" type="password" class="form-control" required>
      </div>
      <button class="btn btn-primary">Entrar</button>
      <a class="btn btn-link" href="recuperar.php">Esqueci minha senha</a>
    </form>
  </div>
</div>

<!-- Renderiza o rodapé-->
<?php render_footer(); ?>
