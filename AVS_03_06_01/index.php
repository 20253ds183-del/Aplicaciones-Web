<?php
// index.php
// Pantalla de inicio de sesion (formulario del recurso AD.03.06.01).
// Si ya hay sesion, se pasa directo al menu principal.
session_start();
if (isset($_SESSION["id_u"])) {
    header("Location: principal.php");
    exit;
}
$error = isset($_GET["error"]) ? $_GET["error"] : "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión - Aplicación Web</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="barra">
        <span class="titulo-barra">Aplicación Web</span>
    </div>

    <div class="contenedor login">
        <h1>Inicio de sesión</h1>

        <?php if ($error == "1") { ?>
            <p class="error">Usuario o contraseña incorrectos, intentalo de nuevo.</p>
        <?php } elseif ($error == "2") { ?>
            <p class="error">Escribe tu usuario y tu contraseña.</p>
        <?php } ?>

        <form action="login.php" method="post">
            <label for="clave_u">Usuario:</label>
            <input type="text" name="clave_u" id="clave_u" required>

            <label for="contra_u">Contraseña:</label>
            <input type="password" name="contra_u" id="contra_u" required>

            <button type="submit">Entrar</button>
        </form>

        <p class="ayuda">Usuario de prueba: <strong>admin</strong> / contraseña: <strong>admin123</strong></p>
    </div>
</body>
</html>
