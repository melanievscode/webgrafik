<?php
require_once __DIR__ . '/../includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = sanitize_input($_POST['nombre'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$nombre || !$email || strlen($password) < 6) {
        $error = 'Verifica los datos. Contraseña mínima: 6 caracteres.';
    } else {
        $stmt = db()->prepare('INSERT INTO usuarios (nombre, email, password, role) VALUES (:nombre, :email, :password, :role)');
        try {
            $stmt->execute([
                'nombre' => $nombre,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role' => 'cliente',
            ]);
            header('Location: /pages/login.php');
            exit;
        } catch (PDOException $e) {
            $error = 'No fue posible registrar. Es posible que el email ya exista.';
        }
    }
}
$pageTitle = 'Registro';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container py-5 text-light"><div class="row justify-content-center"><div class="col-md-6 form-card p-4">
<h1 class="h4">Crear cuenta</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="vstack gap-3">
<input name="nombre" class="form-control" placeholder="Nombre" required>
<input name="email" type="email" class="form-control" placeholder="Email" required>
<input name="password" type="password" class="form-control" placeholder="Contraseña" required>
<button class="btn btn-cyan">Registrarme</button>
</form>
</div></div></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
