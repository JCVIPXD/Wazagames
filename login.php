<?php
session_start();
if (isset($_SESSION['admin'])) {
    header('Location: admin.php');
    exit;
}
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

require 'config/database.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if ($email === '') {
        $error = 'Ingresa un correo válido.';
    } else {
        $statement = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $statement->execute([$email]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $_SESSION['user'] = [
                'email' => $user['email'],
                'name' => $user['name'] ?? 'Usuario',
            ];

            $isAdmin = false;
            if (isset($user['role']) && $user['role'] === 'admin') {
                $isAdmin = true;
            } elseif ($email === 'admin@wazagames.com') {
                $isAdmin = true;
            }

            if ($isAdmin) {
                $_SESSION['admin'] = true;
                header('Location: admin.php');
            } else {
                header('Location: index.php');
            }
            exit;
        }

        $error = 'El correo no existe en la base de datos.';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WazaGames</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="app auth-page">
        <div class="auth-card">
            <div class="brand">
                <span class="brand-icon">🎮</span>
                <span class="brand-name">WAZAGAMES</span>
            </div>

            <h1>Inicia sesión</h1>
            <p class="subtitle">Solo ingresa tu correo registrado para continuar.</p>

            <?php if ($error): ?>
                <div class="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="email">Correo</label>
                    <input type="email" id="email" name="email" placeholder="tu@correo.com" required>
                </div>

                <button type="submit" class="button-primary">Entrar</button>
            </form>

            <p class="footer-note">¿No tienes cuenta? <a href="#">Regístrate</a></p>
        </div>
    </div>
</body>
</html>