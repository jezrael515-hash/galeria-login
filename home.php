<?php
require_once __DIR__ . '/config/config.php';
require_login();
$user = current_user();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Galería Principal</title>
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
                <a class="active" href="home.php">Carrusel</a>
                <a href="gallery.php">Ver todas las fotos</a>
            </nav>
        </div>

        <a class="logout" href="logout.php">Cerrar sesión</a>
    </aside>

    <main class="content">
        <section class="hero">
            <h1>Carrusel de fotos</h1>
            <p>Las imágenes se cargan una por una desde la base de datos mediante peticiones AJAX.</p>
        </section>

        <section class="carousel-card">
            <div class="carousel-frame">
                <img id="carouselImage" alt="Foto del carrusel">
                <div id="emptyState" class="empty-state">No hay fotos todavía. Sube la primera.</div>
            </div>

            <div class="photo-info">
                <h2 id="photoTitle">Sin foto</h2>
                <span id="photoCounter">0 / 0</span>
            </div>

            <div class="carousel-actions">
                <button id="prevBtn">← Regresar</button>
                <button id="nextBtn">Siguiente →</button>
                <button id="deleteBtn" class="danger">Eliminar foto</button>
            </div>

            <form id="uploadForm" class="upload-box" enctype="multipart/form-data">
                <input type="text" name="title" placeholder="Título de la foto">
                <input type="file" name="photo" accept="image/*" required>
                <button type="submit">Subir foto</button>
            </form>

            <div id="message"></div>
        </section>
    </main>

    <script src="assets/js/carousel.js"></script>
</body>
</html>
