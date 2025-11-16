<?php
require_once __DIR__ . '/../config/init.php';
require_login();
if (!is_comerciante()) redirect('index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = strtoupper(trim($_POST['codigo'] ?? ''));
    // Validar que cupom é do comerciante
    $stmt = $pdo->prepare("SELECT c.num_cupom, c.cnpj_comercio, c.dta_inicio_cupom, c.dta_termino_cupom, ca.id_cupom_associado, ca.dta_uso_cupom_associado
                           FROM cupom c LEFT JOIN cupom_associado ca ON ca.num_cupom = c.num_cupom
                           WHERE c.num_cupom = ? AND c.cnpj_comercio = ?");
    $stmt->execute([$codigo, $_SESSION['user']['doc']]);
    $cup = $stmt->fetch();
    if (!$cup) {
        flash('error','Cupom não encontrado para este comércio.');
    } elseif (!$cup['id_cupom_associado']) {
        flash('error','Cupom não está reservado por nenhum associado.');
    } elseif ($cup['dta_termino_cupom'] < today() || $cup['dta_inicio_cupom'] > today()) {
        flash('error','Cupom fora do período de validade.');
    } elseif ($cup['dta_uso_cupom_associado']) {
        flash('error','Cupom já utilizado.');
    } else {
        $upd = $pdo->prepare("UPDATE cupom_associado SET dta_uso_cupom_associado = CURDATE() WHERE id_cupom_associado = ?");
        $upd->execute([$cup['id_cupom_associado']]);
        flash('success','Uso do cupom confirmado!');
    }
}

render_header('Registrar Uso de Cupom');
?>
<form method="post" class="col-md-6">
  <div class="mb-3">
    <label class="form-label">Código do Cupom</label>
    <input name="codigo" class="form-control" maxlength="12" required>
  </div>
  <button class="btn btn-primary">Confirmar uso</button>
</form>
<?php render_footer(); ?>
