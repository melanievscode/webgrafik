<?php
require_once __DIR__ . '/../includes/functions.php';
require_auth();
require_admin();

$serviceCount = (int) db()->query('SELECT COUNT(*) FROM servicios')->fetchColumn();
$orderCount = (int) db()->query('SELECT COUNT(*) FROM pedidos')->fetchColumn();
$pendingCount = (int) db()->query("SELECT COUNT(*) FROM pedidos WHERE estado IN ('pendiente','recibido')")->fetchColumn();

$pageTitle = 'Admin dashboard';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container py-5 text-light">
  <h1 class="h3 mb-4">Panel de administración</h1>
  <div class="row g-3 mb-4">
    <div class="col-md-4"><div class="form-card p-3"><small>Servicios</small><h2><?= $serviceCount ?></h2></div></div>
    <div class="col-md-4"><div class="form-card p-3"><small>Pedidos</small><h2><?= $orderCount ?></h2></div></div>
    <div class="col-md-4"><div class="form-card p-3"><small>Pendientes</small><h2><?= $pendingCount ?></h2></div></div>
  </div>
  <div class="d-flex gap-2">
    <a href="/admin/services.php" class="btn btn-cyan">CRUD Servicios</a>
    <a href="/admin/orders.php" class="btn btn-outline-light">Gestionar pedidos</a>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
