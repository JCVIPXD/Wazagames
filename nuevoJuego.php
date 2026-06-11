<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

require 'config/database.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $platform = trim($_POST['platform'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $rating = floatval($_POST['rating'] ?? 0);

    if ($title === '' || $description === '' || $genre === '' || $platform === '') {
        $message = 'Completa todos los campos obligatorios.';
    } else {
        $statement = $pdo->prepare('INSERT INTO games (title, description, genre, platform, image, rating) VALUES (?, ?, ?, ?, ?, ?)');
        $statement->execute([$title, $description, $genre, $platform, $image, $rating]);
        $message = 'Juego agregado correctamente.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Juego - WazaGames</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="app">
        <header>
            <div class="logo">
                <h1>WAZAGAMES</h1>
            </div>
            <nav class="menu">
                <a href="admin.php">Panel</a>
                <a href="logout.php">Salir</a>
            </nav>
        </header>

        <main class="centered">
            <div class="auth-card">
                <h1>Agregar Nuevo Juego</h1>
                <p class="subtitle">Ingresa los datos para registrar un nuevo juego en la tienda.</p>

                <?php if ($message): ?>
                    <div class="alert"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>

                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <label for="title">Título</label>
                        <input type="text" id="title" name="title" placeholder="Nombre del juego" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Descripción</label>
                        <textarea id="description" name="description" rows="4" placeholder="Descripción breve" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="genre">Género</label>
                        <input type="text" id="genre" name="genre" placeholder="Acción, RPG, etc." required>
                    </div>
                    <div class="form-group">
                        <label for="platform">Plataforma</label>
                        <input type="text" id="platform" name="platform" placeholder="PC, PS5, Xbox, etc." required>
                    </div>
                    <div class="form-group">
                        <label for="image">URL de imagen</label>
                        <input type="text" id="image" name="image" placeholder="https://..." required>
                    </div>
                    <div class="form-group">
                        <label for="rating">Calificación</label>
                        <input type="number" id="rating" name="rating" step="0.1" min="0" max="10" value="0" required>
                    </div>
                    <button type="submit" class="button-primary">Guardar juego</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
