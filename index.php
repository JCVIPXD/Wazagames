<?php
session_start();
require 'config/database.php';

$games = $pdo->query(
    "SELECT * FROM games ORDER BY rating DESC"
)->fetchAll(PDO::FETCH_ASSOC);

$isAdmin = isset($_SESSION['admin']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WazaGames</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="app">
        <header>
            <div class="logo">
                <h1>WAZAGAMES</h1>
            </div>
            <nav class="menu">
                <a href="login.php">Login</a>
                <a href="index.php">Inicio</a>
                <?php if($isAdmin): ?>
                    <a href="admin.php">Admin</a>
                <?php endif; ?>
            </nav>
        </header>

        <main>
            <section class="hero centered">
                <h2>Bienvenido a WazaGames</h2>
                <p>Encuentra tus juegos favoritos, revisa valoraciones y administra tu contenido desde un diseño limpio y centrado.</p>
            </section>

            <section class="grid">
                <?php foreach($games as $game): ?>
                    <article class="card">
                        <img src="<?= htmlspecialchars($game['image']) ?>" alt="Imagen de <?= htmlspecialchars($game['title']) ?>">
                        <div class="card-body">
                            <h3><?= htmlspecialchars($game['title']) ?></h3>
                            <p><?= htmlspecialchars($game['description']) ?></p>
                            <div class="meta">
                                <span><?= htmlspecialchars($game['genre']) ?></span>
                                <span><?= htmlspecialchars($game['platform']) ?></span>
                            </div>
                            <div class="rating">⭐ <?= htmlspecialchars($game['rating']) ?></div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        </main>
    </div>
</body>
</html>