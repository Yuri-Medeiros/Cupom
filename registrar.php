<?php

//Importa arquivos em /lib e config/db.php
require_once __DIR__ . '/config/init.php';

//Renderiza o header
render_header('Cadastro');

?>
<div class="row">
  <div class="col-md-6">
    <div class="card mb-4">
      <div class="card-body">
        <h3 class="card-title">Cadastrar Associado</h3>
        <p><a class="btn btn-success" href="registrar_associado.php">Cadastrar associado</a></p>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card mb-4">
      <div class="card-body">
        <h3 class="card-title">Cadastrar Comerciante</h3>
        <p><a class="btn btn-warning" href="registrar_comerciante.php">Cadastrar comerciante</a></p>
      </div>
    </div>
  </div>
</div>

<!-- Renderiza o rodapé-->
<?php render_footer(); ?>
