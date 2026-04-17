<?php
require_once __DIR__ . '/../includes/functions.php';
$services = fetch_services();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $serviceId = (int) ($_POST['servicio_id'] ?? 0);
    $cantidad = max(1, (int) ($_POST['cantidad'] ?? 1));
    $medidas = (float) ($_POST['medidas'] ?? 0);
    $complejidad = sanitize_input($_POST['complejidad'] ?? 'media');

    $service = fetch_service($serviceId);
    if ($service) {
        $factor = $complejidad === 'alta' ? 1.6 : ($complejidad === 'media' ? 1.25 : 1);
        $estimado = ((float) $service['precio']) * max($medidas, 1) * $cantidad * $factor;

        $filePath = null;
        if (!empty($_FILES['archivo']['name']) && is_uploaded_file($_FILES['archivo']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION));
            $name = uniqid('quote_', true) . '.' . $ext;
            $dest = __DIR__ . '/../uploads/' . $name;
            move_uploaded_file($_FILES['archivo']['tmp_name'], $dest);
            $filePath = '/uploads/' . $name;
        }

        $stmt = db()->prepare('INSERT INTO cotizaciones (usuario_id, servicio_id, cantidad, medidas, complejidad, archivo, estimado, fecha) VALUES (:usuario_id, :servicio_id, :cantidad, :medidas, :complejidad, :archivo, :estimado, NOW())');
        $stmt->execute([
            'usuario_id' => $_SESSION['user_id'] ?? null,
            'servicio_id' => $serviceId,
            'cantidad' => $cantidad,
            'medidas' => $medidas,
            'complejidad' => $complejidad,
            'archivo' => $filePath,
            'estimado' => $estimado,
        ]);

        $msg = 'Cotización enviada. Estimado: $' . number_format($estimado, 2);
    }
}
$pageTitle = 'Cotización';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container py-5 text-light">
<div class="row justify-content-center"><div class="col-lg-8 form-card p-4">
<h1 class="h3">Solicitar cotización avanzada</h1>
<?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="row g-3">
<div class="col-md-6"><label class="form-label">Servicio</label><select name="servicio_id" class="form-select" required><?php foreach ($services as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['nombre']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label">Cantidad</label><input type="number" class="form-control" name="cantidad" min="1" value="1"></div>
<div class="col-md-6"><label class="form-label">Medidas (m)</label><input type="number" step="0.1" name="medidas" class="form-control" value="1"></div>
<div class="col-md-6"><label class="form-label">Complejidad</label><select class="form-select" name="complejidad"><option>baja</option><option selected>media</option><option>alta</option></select></div>
<div class="col-12"><label class="form-label">Subir archivo de referencia</label><input type="file" class="form-control" name="archivo"></div>
<div class="col-12"><button class="btn btn-warning">Generar cotización</button></div>
</form>
</div></div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
