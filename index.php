<?php

//Importa arquivos em /lib e config/db.php
require_once __DIR__ . '/config/init.php';

if (!empty($_SESSION['user'])) {
  //Se usuário logado, direciona para dashboard

  if (is_associado()) redirect('associado/dashboard.php');
  if (is_comerciante()) redirect('comerciante/dashboard.php');
}

//Renderiza o header
render_header('Início');
?>

<!-- Renderiza a pagina de inicio do Site-->
<div class="p-4 bg-white rounded shadow-sm">
  <h1 class="mb-3">Sistema de Cupons de Desconto</h1>
  <p class="text-muted">Associados podem reservar cupons de descontos; Comerciantes podem gerar cupons e registrar o uso.</p>
  <div class="d-flex gap-2">
    <a class="btn btn-primary" href="login.php">Entrar</a>
    <a class="btn btn-success" href="registrar.php">Cadastrar</a>
  </div>
</div>

<!-- Renderiza o rodapé do site-->
<?php render_footer(); ?>
