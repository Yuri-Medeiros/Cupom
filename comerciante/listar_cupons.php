<?php
require_once __DIR__ . '/../config/init.php';
require_login();
if (!is_comerciante()) redirect('index.php');

$filtro = $_GET['filtro'] ?? 'ativos';
$cnpj = $_SESSION['user']['doc'];
$today = today();

$sqlBase = "SELECT c.num_cupom, c.tit_cupom, c.dta_inicio_cupom, c.dta_termino_cupom, c.per_desc_cupom,
                   ca.cpf_associado, ca.dta_cupom_associado, ca.dta_uso_cupom_associado
            FROM cupom c
            LEFT JOIN cupom_associado ca ON ca.num_cupom = c.num_cupom
            WHERE c.cnpj_comercio = :cnpj";

if ($filtro === 'usados') {
    $sql = $sqlBase . " AND ca.dta_uso_cupom_associado IS NOT NULL";
} elseif ($filtro === 'vencidos') {
    $sql = $sqlBase . " AND c.dta_termino_cupom < :today AND (ca.dta_uso_cupom_associado IS NULL)";
} else { // ativos
    $sql = $sqlBase . " AND c.dta_inicio_cupom <= :today AND c.dta_termino_cupom >= :today";
}

$sql .= " ORDER BY c.dta_inicio_cupom DESC, c.tit_cupom";

$stmt = $pdo->prepare($sql);
$params = [':cnpj' => $cnpj];
if ($filtro != 'usados') $params[':today'] = $today;
$stmt->execute($params);
$rows = $stmt->fetchAll();

render_header('Meus Cupons');
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Meus cupons</h3>
  <div>
    <a class="btn btn-outline-secondary btn-sm <?= $filtro==='ativos'?'active':'' ?>" href="?filtro=ativos">Ativos</a>
    <a class="btn btn-outline-secondary btn-sm <?= $filtro==='usados'?'active':'' ?>" href="?filtro=usados">Usados</a>
    <a class="btn btn-outline-secondary btn-sm <?= $filtro==='vencidos'?'active':'' ?>" href="?filtro=vencidos">Vencidos</a>
  </div>
</div>
<table class="table table-striped table-sm">
  <thead><tr>
    <th>Cupom</th><th>Título</th><th>Início</th><th>Término</th><th>%</th><th>CPF associado</th><th>Reservado em</th><th>Usado em</th>
  </tr></thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><code><?= e($r['num_cupom']) ?></code></td>
        <td><?= e($r['tit_cupom']) ?></td>
        <td><?= e($r['dta_inicio_cupom']) ?></td>
        <td><?= e($r['dta_termino_cupom']) ?></td>
        <td><?= e($r['per_desc_cupom']) ?></td>
        <td><?= e($r['cpf_associado']) ?></td>
        <td><?= e($r['dta_cupom_associado']) ?></td>
        <td><?= e($r['dta_uso_cupom_associado']) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php render_footer(); ?>
