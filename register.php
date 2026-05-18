<?php
require_once __DIR__ . '/classes/Auth.php';

if (is_logged_in()) {
    redirect('home.php');
}

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $result = Auth::register($_POST['username'] ?? '', $_POST['email'] ?? '', $_POST['password'] ?? '');
        $message = $result['message'];
        $success = $result['ok'];
    } catch (Throwable $e) {
        $message = 'No se pudo registrar. Revisa que el usuario o correo no existan.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro | Galería</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="auth-body">
    <main class="auth-card">
        <h1>Crear cuenta</h1>
        <p>Regístrate para subir y administrar tus fotos.</p>

        <?php if ($message): ?>
            <div class="alert <?= $success ? 'success' : 'error' ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Usuario</label>
            <input type="text" name="username" placeholder="Tu usuario" required>

            <label>Correo</label>
            <input type="email" name="email" placeholder="correo@ejemplo.com" required>

            <label>Contraseña</label>
            <input type="password" name="password" placeholder="Mínimo 6 caracteres" required>

            <button type="submit">Registrarme</button>
        </form>

        <a class="auth-link" href="login.php">Ya tengo cuenta</a>
    </main>
</body>
</html>
