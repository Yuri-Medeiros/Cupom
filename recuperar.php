<?php

//Importa arquivos em /lib e config/db.php
require_once __DIR__ . '/config/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'] ?? 'associado';
    $doc = only_digits($_POST['doc'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if (!validate_email($email)) {
        flash('error','E-mail inválido.');
    } else {
        $table = $tipo === 'associado' ? 'associado' : 'comercio';
        $doccol = $tipo === 'associado' ? 'cpf_associado' : 'cnpj_comercio';
        $emailcol = $tipo === 'associado' ? 'email_associado' : 'email_comercio';
        $sencol = $tipo === 'associado' ? 'sen_associado' : 'sen_comercio';

        $stmt = $pdo->prepare("SELECT $doccol as doc FROM $table WHERE $doccol = ? AND $emailcol = ?");
        $stmt->execute([$doc, $email]);
        $found = $stmt->fetch();
        if ($found) {
            $new = bin2hex(random_bytes(4));
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $upd = $pdo->prepare("UPDATE $table SET $sencol = ? WHERE $doccol = ?");
            $upd->execute([$hash, $doc]);
            flash('success', 'Senha redefinida (ambiente de testes). Nova senha: ' . $new);
            redirect('login.php');
        } else {
            flash('error','Dados não encontrados.');
        }
    }
}
//Renderiza o header
render_header('Recuperar Senha');

?>
<form method="post" class="col-md-6">
  <div class="mb-3">
    <label class="form-label">Perfil</label><br>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="tipo" value="associado" checked>
      <label class="form-check-label">Associado</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="tipo" value="comerciante">
      <label class="form-check-label">Comerciante</label>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">CPF/CNPJ</label>
    <input name="doc" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">E-mail</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <button class="btn btn-primary">Redefinir senha</button>
</form>

<!-- Renderiza o rodapé-->
<?php render_footer(); ?>
