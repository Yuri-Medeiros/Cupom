<?php

//Importa arquivos em /lib e config/db.php
require_once __DIR__ . '/config/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  //Se formulário enviado

    $cpf = only_digits($_POST['cpf'] ?? '');
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!validate_cpf($cpf)) {
      //Se cpf errado, exibe erro
        flash('error','CPF inválido.');

    } elseif (!validate_email($email)) {
      //Se email invalido, exibe erro

        flash('error','E-mail inválido.');

    } elseif (!validate_passwords($senha, $confirm)) {
      //Se senha errada, exibe senha

        flash('error','Senha e confirmação precisam coincidir (mín. 6 caracteres).');

      } else {

        //Criptografa senha
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO associado (cpf_associado, nom_associado, email_associado, sen_associado) VALUES (?, ?, ?, ?)");
        
        try {
          //Tenta salvar no banco de dados
            $stmt->execute([$cpf, $nome, $email, $hash]);
            flash('success','Cadastro realizado! Faça login.');

            //Redireciona para login
            redirect('login.php');
        
          } catch (PDOException $e) {
            //CPF ja cadastrado
        
            flash('error','CPF ou e-mail já cadastrado.');
        }
    }
}

//Renderiza o header
render_header('Cadastrar Associado');

?>
<form method="post" class="col-md-6">
  <div class="mb-3">
    <label class="form-label">CPF</label>
    <input name="cpf" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Nome</label>
    <input name="nome" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">E-mail</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Senha</label>
    <input type="password" name="senha" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Confirmar Senha</label>
    <input type="password" name="confirm" class="form-control" required>
  </div>
  <button class="btn btn-success">Cadastrar</button>
</form>

<!-- Renderiza o rodapé-->
<?php render_footer(); ?>
