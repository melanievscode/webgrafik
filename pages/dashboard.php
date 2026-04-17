<?php
require_once __DIR__ . '/../includes/functions.php';
require_auth();

$stmt = db()->prepare('SELECT p.*, s.nombre AS servicio_nombre FROM pedidos p JOIN servicios s ON s.id = p.servicio_id WHERE p.usuario_id = :uid ORDER BY p.id DESC');
$stmt->execute(['uid' => $_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$pageTitle = 'Mi panel';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container py-5 text-light">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Hola, <?= e($_SESSION['user_name'] ?? 'cliente') ?></h1>
    <a href="/pages/order.php" class="btn btn-cyan">Nuevo pedido</a>
  </div>
  <div class="row g-3">
    <?php foreach ($orders as $order): $progress = pedido_progress($order['estado']); ?>
      <div class="col-12">
        <div class="form-card p-3">
          <div class="d-flex justify-content-between flex-wrap"><strong>#<?= (int)$order['id'] ?> - <?= e($order['servicio_nombre']) ?></strong><span>$<?= number_format((float)$order['total'],2) ?></span></div>
          <small class="text-secondary">Estado: <?= e($order['estado']) ?> · <?= e((string)$order['fecha']) ?></small>
          <div class="progress mt-2"><div class="progress-bar bg-info" role="progressbar" style="width: <?= $progress ?>%"></div></div>
          <small><?= $progress ?>% completado</small>
          <?php if (!empty($order['imagen_progreso'])): ?><div><a href="<?= e($order['imagen_progreso']) ?>" target="_blank" class="link-info">Ver avance visual</a></div><?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (!$orders): ?><p>No tienes pedidos todavía.</p><?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
