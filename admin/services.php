<?php
require_once __DIR__ . '/../includes/functions.php';
require_auth();
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'create';
    if ($action === 'delete') {
        $stmt = db()->prepare('DELETE FROM servicios WHERE id = :id');
        $stmt->execute(['id' => (int)$_POST['id']]);
    } else {
        $params = [
            'nombre' => sanitize_input($_POST['nombre'] ?? ''),
            'descripcion' => sanitize_input($_POST['descripcion'] ?? ''),
            'precio' => (float) ($_POST['precio'] ?? 0),
            'tipo' => sanitize_input($_POST['tipo'] ?? ''),
            'imagen' => sanitize_input($_POST['imagen'] ?? ''),
        ];
        if ($action === 'edit') {
            $params['id'] = (int) $_POST['id'];
            $stmt = db()->prepare('UPDATE servicios SET nombre=:nombre, descripcion=:descripcion, precio=:precio, tipo=:tipo, imagen=:imagen WHERE id=:id');
        } else {
            $stmt = db()->prepare('INSERT INTO servicios (nombre, descripcion, precio, tipo, imagen) VALUES (:nombre, :descripcion, :precio, :tipo, :imagen)');
        }
        $stmt->execute($params);
    }
    header('Location: /admin/services.php');
    exit;
}

$services = fetch_services();
$pageTitle = 'Admin servicios';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container py-5 text-light">
  <h1 class="h3">CRUD Servicios</h1>
  <div class="form-card p-3 mb-4">
    <form method="post" class="row g-2">
      <input type="hidden" name="action" value="create">
      <div class="col-md-3"><input class="form-control" name="nombre" placeholder="Nombre" required></div>
      <div class="col-md-3"><input class="form-control" name="tipo" placeholder="Tipo" required></div>
      <div class="col-md-2"><input class="form-control" name="precio" type="number" step="0.01" placeholder="Precio" required></div>
      <div class="col-md-4"><input class="form-control" name="imagen" placeholder="URL imagen" required></div>
      <div class="col-12"><textarea class="form-control" name="descripcion" placeholder="Descripción" required></textarea></div>
      <div class="col-12"><button class="btn btn-cyan">Crear servicio</button></div>
    </form>
  </div>
  <div class="table-responsive">
    <table class="table table-dark table-striped align-middle">
      <thead><tr><th>ID</th><th>Nombre</th><th>Tipo</th><th>Precio</th><th>Acción</th></tr></thead>
      <tbody>
      <?php foreach ($services as $s): ?>
        <tr>
          <td><?= (int)$s['id'] ?></td><td><?= e($s['nombre']) ?></td><td><?= e($s['tipo']) ?></td><td>$<?= number_format((float)$s['precio'],2) ?></td>
          <td>
            <form method="post" class="d-inline">
              <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
              <button class="btn btn-sm btn-danger">Eliminar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
