<?php
require_once __DIR__ . '/classes/Auth.php';

if (is_logged_in()) {
    redirect('home.php');
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = Auth::login($_POST['user'] ?? '', $_POST['password'] ?? '');
    if ($result['ok']) {
        redirect('home.php');
    }
    $message = $result['message'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login | Galería</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="auth-body">
    <main class="auth-card">
        <h1>Bienvenido</h1>
        <p>Inicia sesión para entrar a tu galería.</p>

        <?php if ($message): ?>
            <div class="alert error"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Usuario o correo</label>
            <input type="text" name="user" placeholder="Usuario o correo" required>

            <label>Contraseña</label>
            <input type="password" name="password" placeholder="Tu contraseña" required>

            <button type="submit">Entrar</button>
        </form>

        <a class="auth-link" href="register.php">Crear cuenta nueva</a>
    </main>
</body>
</html>
