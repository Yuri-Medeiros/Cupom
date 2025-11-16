<?php
require_once __DIR__ . '/../config/init.php';
require_login();
if (!is_comerciante()) redirect('index.php');
render_header('Painel do Comerciante');
?>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <h5 class="card-title">Gerar cupons</h5>
      <p class="card-text">Defina período, desconto e quantidade.</p>
      <a class="btn btn-warning" href="cadastrar_cupom.php">Gerar</a>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <h5 class="card-title">Meus cupons</h5>
      <p class="card-text">Listar/filtrar cupons ativos, usados e vencidos.</p>
      <a class="btn btn-secondary" href="listar_cupons.php">Listar</a>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <h5 class="card-title">Registrar uso</h5>
      <p class="card-text">Confirme o uso de um cupom apresentado.</p>
      <a class="btn btn-primary" href="registrar_uso.php">Registrar</a>
    </div></div>
  </div>
</div>
<?php render_footer(); ?>
