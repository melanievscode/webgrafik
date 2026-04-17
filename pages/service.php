<?php
require_once __DIR__ . '/../includes/functions.php';
$id = (int) ($_GET['id'] ?? 0);
$service = fetch_service($id);
if (!$service) {
    http_response_code(404);
    exit('Servicio no encontrado.');
}
$pageTitle = $service['nombre'] . ' | Servicio';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container py-5 text-light">
  <div class="row g-4 align-items-center">
    <div class="col-md-6"><img src="<?= e($service['imagen']) ?>" class="img-fluid rounded-4" alt="<?= e($service['nombre']) ?>"></div>
    <div class="col-md-6">
      <span class="badge text-bg-info mb-2"><?= e($service['tipo']) ?></span>
      <h1><?= e($service['nombre']) ?></h1>
      <p><?= e($service['descripcion']) ?></p>
      <h4>Precio base: $<?= number_format((float) $service['precio'], 2) ?></h4>
      <a class="btn btn-cyan" href="/pages/order.php?service_id=<?= (int)$service['id'] ?>">Personalizar pedido</a>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
