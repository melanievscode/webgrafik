<?php
require_once __DIR__ . '/../includes/functions.php';
require_auth();
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $estado = sanitize_input($_POST['estado'] ?? 'recibido');
    $progreso = pedido_progress($estado);
    $imgProgress = null;
    if (!empty($_FILES['imagen_progreso']['name']) && is_uploaded_file($_FILES['imagen_progreso']['tmp_name'])) {
        $ext = strtolower(pathinfo($_FILES['imagen_progreso']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
            $name = uniqid('progress_', true) . '.' . $ext;
            move_uploaded_file($_FILES['imagen_progreso']['tmp_name'], __DIR__ . '/../uploads/' . $name);
            $imgProgress = '/uploads/' . $name;
        }
    }

    if ($imgProgress) {
        $stmt = db()->prepare('UPDATE pedidos SET estado=:estado, progreso=:progreso, imagen_progreso=:img WHERE id=:id');
        $stmt->execute(['estado' => $estado, 'progreso' => $progreso, 'img' => $imgProgress, 'id' => $id]);
    } else {
        $stmt = db()->prepare('UPDATE pedidos SET estado=:estado, progreso=:progreso WHERE id=:id');
        $stmt->execute(['estado' => $estado, 'progreso' => $progreso, 'id' => $id]);
    }
    header('Location: /admin/orders.php');
    exit;
}

$orders = db()->query('SELECT p.*, u.nombre AS cliente, s.nombre AS servicio FROM pedidos p JOIN usuarios u ON u.id = p.usuario_id JOIN servicios s ON s.id = p.servicio_id ORDER BY p.id DESC')->fetchAll();
$pageTitle = 'Admin pedidos';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container py-5 text-light">
  <h1 class="h3 mb-3">Gestión de pedidos</h1>
  <div class="vstack gap-3">
    <?php foreach ($orders as $o): ?>
      <div class="form-card p-3">
        <div class="d-flex justify-content-between"><strong>#<?= (int)$o['id'] ?> - <?= e($o['cliente']) ?></strong><span><?= e($o['servicio']) ?> · $<?= number_format((float)$o['total'],2) ?></span></div>
        <small><?= e($o['estado']) ?> · Progreso: <?= (int)$o['progreso'] ?>%</small>
        <form method="post" enctype="multipart/form-data" class="row g-2 mt-1">
          <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
          <div class="col-md-4"><select name="estado" class="form-select"><option>recibido</option><option>diseño</option><option>producción</option><option>impresión</option><option>finalizado</option></select></div>
          <div class="col-md-5"><input type="file" name="imagen_progreso" class="form-control"></div>
          <div class="col-md-3"><button class="btn btn-cyan w-100">Actualizar</button></div>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
