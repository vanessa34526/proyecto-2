<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    header('Location: index.php');
    exit;
}

if (isset($_SESSION['username'])) {
    $usuario = htmlspecialchars($_SESSION['username']);
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Productos – Belleza</title>
        <link rel="stylesheet" href="styles.css">
        <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    </head>
    <body>
    <div class="dashboard-container">
        <h2>¡Bienvenida, <?= $usuario ?>!</h2>
        <form method="post">
            <button type="submit" name="logout" class="btn-rosa">Cerrar Sesión</button>
        </form>

        <div class="product-grid">
            <div class="product-card">
                <i class="fas fa-pump-soap fa-2x"></i>
                <h3>Crema Facial</h3>
                <p>$299 MXN</p>
            </div>
            <div class="product-card">
                <i class="fas fa-palette fa-2x"></i>
                <h3>Paleta de Sombras</h3>
                <p>$449 MXN</p>
            </div>
            <div class="product-card">
                <i class="fas fa-mask-face fa-2x"></i>
                <h3>Mascarilla Hidratante</h3>
                <p>$199 MXN</p>
            </div>
            <!-- Agrega más productos con íconos similares -->
        </div>
    </div>
    </body>
    </html>
    <?php
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $usuarioInput = $_POST['username'] ?? '';
    $claveInput = $_POST['password'] ?? '';

    $credenciales = [
        'usuario1' => 'contraseña123',
        'beautyqueen' => 'rosadelamoda'
    ];

    if (isset($credenciales[$usuarioInput]) && $credenciales[$usuarioInput] === $claveInput) {
        $_SESSION['username'] = $usuarioInput;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos.';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio de Sesión – Belleza</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>
<div class="login-container">
    <h2><i class="fas fa-palette"></i> Bienvenida a Belleza</h2>
    <?php if ($error): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form action="index.php" method="post">
        <label for="username"><i class="fas fa-user"></i> Usuario:</label>
        <input type="text" id="username" name="username" required>

        <label for="password"><i class="fas fa-lock"></i> Contraseña:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" name="login" class="btn-rosa">
            <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
        </button>
    </form>
</div>
</body>
</html>
