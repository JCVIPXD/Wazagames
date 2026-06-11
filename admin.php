<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - WazaGames</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="app">
        <header>
            <div class="logo">
                <h1>WAZAGAMES</h1>
            </div>
            <nav class="menu">
                <a href="index.php">Inicio</a>
                <a href="logout.php">Salir</a>
            </nav>
        </header>

        <main class="centered">
            <?php include __DIR__ . '/views/admin.php'; ?>
        </main>
    </div>
</body>
</html>
