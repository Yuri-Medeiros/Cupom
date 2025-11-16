<?php
require_once __DIR__ . '/../config/init.php';
require_login();
if (!is_associado()) redirect('index.php');

$cat = intval($_GET['categoria'] ?? 0);
$today = today();

// categorias
$cats = $pdo->query("SELECT id_categoria, nom_categoria FROM categoria ORDER BY nom_categoria")->fetchAll();

// reservation POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reservar'])) {
    $code = $_POST['reservar'];
    try {
        $pdo->beginTransaction();
        // Check if still available & valid
        $q = $pdo->prepare("SELECT c.num_cupom FROM cupom c
            LEFT JOIN cupom_associado ca ON ca.num_cupom = c.num_cupom
            JOIN comercio co ON co.cnpj_comercio = c.cnpj_comercio
            WHERE c.num_cupom = ? AND ca.num_cupom IS NULL AND c.dta_inicio_cupom <= CURDATE() AND c.dta_termino_cupom >= CURDATE()");
        $q->execute([$code]);
        $ok = $q->fetch();
        if (!$ok) throw new Exception('Cupom indisponível.');
        $ins = $pdo->prepare("INSERT INTO cupom_associado (num_cupom, cpf_associado, dta_cupom_associado) VALUES (?, ?, CURDATE())");
        $ins->execute([$code, $_SESSION['user']['doc']]);
        $pdo->commit();
        flash('success','Cupom reservado com sucesso!');
    } catch (Throwable $e) {
        $pdo->rollBack();
        flash('error','Não foi possível reservar. Outro usuário pode ter reservado antes.');
    }
}

// listar cupons válidos não reservados, por categoria (se selecionada)
$sql = "SELECT c.num_cupom, c.tit_cupom, c.dta_inicio_cupom, c.dta_termino_cupom, c.per_desc_cupom,
               co.nom_fantasia_comercio, ca2.nom_categoria
        FROM cupom c
        JOIN comercio co ON co.cnpj_comercio = c.cnpj_comercio
        JOIN categoria ca2 ON ca2.id_categoria = co.id_categoria
        LEFT JOIN cupom_associado r ON r.num_cupom = c.num_cupom
        WHERE r.num_cupom IS NULL AND c.dta_inicio_cupom <= :today AND c.dta_termino_cupom >= :today";
$params = [':today' => $today];
if ($cat > 0) { $sql .= " AND co.id_categoria = :cat"; $params[':cat'] = $cat; }
$sql .= " ORDER BY c.dta_inicio_cupom DESC, c.tit_cupom";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

render_header('Reservar Cupons');
?>
<form class="row mb-3">
  <div class="col-md-4">
    <label class="form-label">Categoria do comércio</label>
    <select name="categoria" class="form-select" onchange="this.form.submit()">
      <option value="0">Todas</option>
      <?php foreach ($cats as $c): ?>
        <option value="<?= $c['id_categoria'] ?>" <?= $cat==$c['id_categoria']?'selected':'' ?>><?= e($c['nom_categoria']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
</form>
<table class="table table-striped table-sm">
  <thead><tr><th>Comércio</th><th>Categoria</th><th>Título</th><th>%</th><th>Início</th><th>Término</th><th>Ação</th></tr></thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e($r['nom_fantasia_comercio']) ?></td>
        <td><?= e($r['nom_categoria']) ?></td>
        <td><?= e($r['tit_cupom']) ?></td>
        <td><?= e($r['per_desc_cupom']) ?></td>
        <td><?= e($r['dta_inicio_cupom']) ?></td>
        <td><?= e($r['dta_termino_cupom']) ?></td>
        <td>
          <form method="post" onsubmit="return confirm('Confirmar reserva deste cupom?');">
            <input type="hidden" name="reservar" value="<?= e($r['num_cupom']) ?>">
            <button class="btn btn-sm btn-primary">Reservar</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php render_footer(); ?>
