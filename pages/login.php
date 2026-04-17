<?php
require_once __DIR__ . '/../includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Completa email y contraseña.';
    } else {
        $stmt = db()->prepare('SELECT * FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['nombre'];
            $_SESSION['role'] = $user['role'] ?? 'cliente';
            header('Location: /pages/dashboard.php');
            exit;
        }
        $error = 'Credenciales inválidas.';
    }
}
$pageTitle = 'Login';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container py-5 text-light"><div class="row justify-content-center"><div class="col-md-6 form-card p-4">
<h1 class="h4">Iniciar sesión</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="vstack gap-3">
<input name="email" type="email" class="form-control" placeholder="Email" required>
<input name="password" type="password" class="form-control" placeholder="Contraseña" required>
<button class="btn btn-cyan">Entrar</button>
<a href="/pages/register.php" class="small link-light">¿No tienes cuenta? Regístrate</a>
</form>
</div></div></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
