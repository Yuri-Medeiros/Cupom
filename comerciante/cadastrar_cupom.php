<?php
require_once __DIR__ . '/../config/init.php';
require_login();
if (!is_comerciante()) redirect('index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $ini = $_POST['inicio'] ?? '';
    $fim = $_POST['fim'] ?? '';
    $perc = floatval($_POST['percentual'] ?? 0);
    $qtd = intval($_POST['quantidade'] ?? 0);
    $today = today();

    if (!$titulo || !$ini || !$fim || $perc <= 0 || $perc > 100 || $qtd < 1) {
        flash('error','Preencha todos os campos corretamente.');
    } elseif ($ini > $fim || $fim < $today) {
        flash('error','Período inválido (início deve ser ≤ fim e término não pode ser no passado).');
    } else {
        $pdo->beginTransaction();
        try {
            for ($i=0; $i<$qtd; $i++) {
                $code = generate_coupon_code();
                $stmt = $pdo->prepare("INSERT INTO cupom (num_cupom, tit_cupom, cnpj_comercio, dta_emissao_cupom, dta_inicio_cupom, dta_termino_cupom, per_desc_cupom) VALUES (?, ?, ?, CURDATE(), ?, ?, ?)");
                $stmt->execute([$code, $titulo, $_SESSION['user']['doc'], $ini, $fim, $perc]);
            }
            $pdo->commit();
            flash('success',"Foram gerados $qtd cupons.");
            redirect('listar_cupons.php');
        } catch (Throwable $e) {
            $pdo->rollBack();
            flash('error','Erro ao gerar cupons.');
        }
    }
}

render_header('Gerar Cupons');
?>
<form method="post" class="col-md-8">
  <div class="mb-3">
    <label class="form-label">Título da promoção</label>
    <input name="titulo" class="form-control" required maxlength="50">
  </div>
  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label">Início</label>
      <input type="date" name="inicio" class="form-control" required>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Término</label>
      <input type="date" name="fim" class="form-control" required>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Percentual de desconto (%)</label>
      <input type="number" step="0.01" name="percentual" class="form-control" required>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Quantidade de cupons</label>
    <input type="number" name="quantidade" class="form-control" required min="1" max="1000">
  </div>
  <button class="btn btn-warning">Gerar cupons</button>
</form>
<?php render_footer(); ?>
