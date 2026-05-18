<?php
require_once __DIR__ . '/config/config.php';
require_login();
$user = current_user();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Todas las Fotos</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="app-body">
    <aside class="sidebar">
        <div>
            <div class="user-box">
                <span>Usuario</span>
                <strong><?= htmlspecialchars($user['username']) ?></strong>
                <small>BD: <?= htmlspecialchars($user['db'] ?? Database::driver()) ?></small>
            </div>

            <nav class="menu">
                <a href="home.php">Carrusel</a>
                <a class="active" href="gallery.php">Ver todas las fotos</a>
            </nav>
        </div>

        <a class="logout" href="logout.php">Cerrar sesión</a>
    </aside>

    <main class="content">
        <section class="hero">
            <h1>Lista de fotos</h1>
            <p>Visualiza, sube y elimina todas las imágenes guardadas en la base de datos.</p>
        </section>

        <section class="list-panel">
            <form id="uploadForm" class="upload-box" enctype="multipart/form-data">
                <input type="text" name="title" placeholder="Título de la foto">
                <input type="file" name="photo" accept="image/*" required>
                <button type="submit">Subir foto</button>
            </form>

            <div id="message"></div>
            <div id="photoList" class="photo-list"></div>
        </section>
    </main>

    <script src="assets/js/gallery.js"></script>
</body>
</html>
