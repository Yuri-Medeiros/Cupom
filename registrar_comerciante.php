<?php

//Importa arquivos em /lib e config/db.php
require_once __DIR__ . '/config/init.php';

// carregar categorias
$cats = $pdo->query("SELECT id_categoria, nom_categoria FROM categoria ORDER BY nom_categoria")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cnpj = only_digits($_POST['cnpj'] ?? '');
    $fantasia = trim($_POST['fantasia'] ?? '');
    $razao = trim($_POST['razao'] ?? '');
    $id_categoria = intval($_POST['id_categoria'] ?? 0);
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!validate_cnpj($cnpj)) {
        flash('error','CNPJ inválido.');
    } elseif ($id_categoria <= 0) {
        flash('error','Selecione a categoria.');
    } elseif (!validate_email($email)) {
        flash('error','E-mail inválido.');
    } elseif (!validate_passwords($senha, $confirm)) {
        flash('error','Senha e confirmação precisam coincidir (mín. 6 caracteres).');
    } else {
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO comercio (cnpj_comercio, id_categoria, raz_social_comercio, nom_fantasia_comercio, email_comercio, sen_comercio) VALUES (?, ?, ?, ?, ?, ?)");
        try {
            $stmt->execute([$cnpj, $id_categoria, $razao, $fantasia, $email, $hash]);
            flash('success','Cadastro realizado! Faça login.');
            redirect('login.php');
        } catch (PDOException $e) {
            flash('error','CNPJ ou e-mail já cadastrado.');
        }
    }
}

//Renderiza o header
render_header('Cadastrar Comerciante');

?>
<form method="post" class="col-md-8">
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">CNPJ</label>
      <input name="cnpj" class="form-control" required>
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Categoria</label>
      <select name="id_categoria" class="form-select" required>
        <option value="">Selecione</option>
        <?php foreach ($cats as $c): ?>
          <option value="<?= $c['id_categoria'] ?>"><?= e($c['nom_categoria']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Razão Social</label>
    <input name="razao" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Nome Fantasia</label>
    <input name="fantasia" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">E-mail</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Senha</label>
      <input type="password" name="senha" class="form-control" required>
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Confirmar Senha</label>
      <input type="password" name="confirm" class="form-control" required>
    </div>
  </div>
  <button class="btn btn-warning">Cadastrar</button>
</form>

<!-- Renderiza o rodapé-->
<?php render_footer(); ?>
