<?php
require_once __DIR__ . '/../config/init.php';

require_login();

if (!is_associado()) redirect('index.php');

render_header('Painel do Associado');

?>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <h5 class="card-title">Reservar cupons</h5>
      <p class="card-text">Pesquise por categoria e reserve.</p>
      <a class="btn btn-primary" href="reservar.php">Reservar</a>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <h5 class="card-title">Minhas reservas</h5>
      <p class="card-text">Acompanhe status e validade.</p>
      <a class="btn btn-secondary" href="minhas_reservas.php">Ver reservas</a>
    </div></div>
  </div>
</div>

<?php render_footer(); ?>
