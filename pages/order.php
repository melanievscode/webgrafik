<?php
require_once __DIR__ . '/../includes/functions.php';
require_auth();

$services = fetch_services();
$selectedServiceId = (int) ($_GET['service_id'] ?? 0);
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $serviceId = (int) ($_POST['servicio_id'] ?? 0);
    $cantidad = max(1, (int) ($_POST['cantidad'] ?? 1));
    $metros = (float) ($_POST['metros'] ?? 0);
    $material = sanitize_input($_POST['material'] ?? 'estandar');
    $detalles = sanitize_input($_POST['detalles'] ?? '');

    $service = fetch_service($serviceId);
    if (!$service) {
        $error = 'Servicio inválido.';
    } else {
        $base = (float) $service['precio'];
        $total = $base * $cantidad;
        if ($service['tipo'] === 'sublimación') {
            $total = calculate_sublimation_price($base, max($metros, 1));
        }

        $filePath = null;
        if (!empty($_FILES['archivo']['name']) && is_uploaded_file($_FILES['archivo']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'pdf', 'ai'], true)) {
                $name = uniqid('pedido_', true) . '.' . $ext;
                $dest = __DIR__ . '/../uploads/' . $name;
                move_uploaded_file($_FILES['archivo']['tmp_name'], $dest);
                $filePath = '/uploads/' . $name;
            }
        }

        $stmt = db()->prepare('INSERT INTO pedidos (usuario_id, servicio_id, detalles, estado, total, fecha, progreso, archivo) VALUES (:usuario_id, :servicio_id, :detalles, :estado, :total, NOW(), :progreso, :archivo)');
        $jsonDetails = json_encode([
            'cantidad' => $cantidad,
            'metros' => $metros,
            'material' => $material,
            'detalles' => $detalles,
            'ia' => ai_recommendation($service['tipo'], $cantidad, $metros, 'media'),
        ], JSON_UNESCAPED_UNICODE);

        $stmt->execute([
            'usuario_id' => $_SESSION['user_id'],
            'servicio_id' => $serviceId,
            'detalles' => $jsonDetails,
            'estado' => 'recibido',
            'total' => $total,
            'progreso' => 20,
            'archivo' => $filePath,
        ]);
        $success = 'Pedido guardado correctamente.';
    }
}

$pageTitle = 'Nuevo pedido';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container py-5 text-light">
  <div class="row justify-content-center">
    <div class="col-lg-8 form-card p-4">
      <h1 class="h3">Personaliza tu pedido</h1>
      <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
      <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <form method="post" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-6"><label class="form-label">Servicio</label><select name="servicio_id" id="servicio_tipo" class="form-select" required>
          <?php foreach ($services as $service): ?>
            <option data-type="<?= e($service['tipo']) ?>" value="<?= (int)$service['id'] ?>" <?= $selectedServiceId === (int)$service['id'] ? 'selected' : '' ?>><?= e($service['nombre']) ?> (<?= e($service['tipo']) ?>)</option>
          <?php endforeach; ?>
        </select></div>
        <div class="col-md-6"><label class="form-label">Cantidad</label><input type="number" min="1" name="cantidad" class="form-control" value="1" required></div>
        <div class="col-md-6 d-none" id="metros_group"><label class="form-label">Metros (sublimación)</label><input type="number" min="0" step="0.1" name="metros" class="form-control" value="0"></div>
        <div class="col-md-6"><label class="form-label">Material</label><select name="material" class="form-select"><option>estandar</option><option>premium</option><option>eco</option></select></div>
        <div class="col-12"><label class="form-label">Detalles del pedido</label><textarea name="detalles" class="form-control" rows="4"></textarea></div>
        <div class="col-12"><label class="form-label">Subir archivo</label><input type="file" name="archivo" class="form-control"></div>
        <div class="col-12"><button class="btn btn-cyan">Guardar pedido</button></div>
      </form>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
