<?php
require_once __DIR__ . '/../config/init.php';
require_login();
if (!is_associado()) redirect('/ndex.php');

$filtro = $_GET['filtro'] ?? 'ativos';
$cpf = $_SESSION['user']['doc'];
$today = today();

$sqlBase = "SELECT c.num_cupom, c.tit_cupom, c.dta_inicio_cupom, c.dta_termino_cupom, c.per_desc_cupom,
                   co.nom_fantasia_comercio, ca.dta_cupom_associado, ca.dta_uso_cupom_associado
            FROM cupom_associado ca
            JOIN cupom c ON c.num_cupom = ca.num_cupom
            JOIN comercio co ON co.cnpj_comercio = c.cnpj_comercio
            WHERE ca.cpf_associado = :cpf";

if ($filtro === 'usados') {
    $sql = $sqlBase . " AND ca.dta_uso_cupom_associado IS NOT NULL";
} elseif ($filtro === 'vencidos') {
    $sql = $sqlBase . " AND c.dta_termino_cupom < :today AND (ca.dta_uso_cupom_associado IS NULL)";
} else { // ativos
    $sql = $sqlBase . " AND c.dta_inicio_cupom <= :today AND c.dta_termino_cupom >= :today";
}
$sql .= " ORDER BY c.dta_inicio_cupom DESC";

$stmt = $pdo->prepare($sql);
$params = [':cpf' => $cpf];
if ($filtro != 'usados') $params[':today'] = $today;
$stmt->execute($params);
$rows = $stmt->fetchAll();

render_header('Minhas Reservas');
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Minhas reservas</h3>
  <div>
    <a class="btn btn-outline-secondary btn-sm <?= $filtro==='ativos'?'active':'' ?>" href="?filtro=ativos">Ativos</a>
    <a class="btn btn-outline-secondary btn-sm <?= $filtro==='usados'?'active':'' ?>" href="?filtro=usados">Usados</a>
    <a class="btn btn-outline-secondary btn-sm <?= $filtro==='vencidos'?'active':'' ?>" href="?filtro=vencidos">Vencidos</a>
  </div>
</div>
<table class="table table-striped table-sm">
  <thead><tr>
    <th>Código</th><th>Título</th><th>Comércio</th><th>%</th><th>Reservado em</th><th>Validade</th><th>Usado em</th>
  </tr></thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><code><?= e($r['num_cupom']) ?></code></td>
        <td><?= e($r['tit_cupom']) ?></td>
        <td><?= e($r['nom_fantasia_comercio']) ?></td>
        <td><?= e($r['per_desc_cupom']) ?></td>
        <td><?= e($r['dta_cupom_associado']) ?></td>
        <td><?= e($r['dta_inicio_cupom']) . ' a ' . e($r['dta_termino_cupom']) ?></td>
        <td><?= e($r['dta_uso_cupom_associado']) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php render_footer(); ?>
