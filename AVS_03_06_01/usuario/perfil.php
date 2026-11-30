<?php
// usuario/perfil.php
// Pagina protegida: aqui el usuario sube su foto de perfil.
// Si no hay sesion, se regresa al inicio de sesion.
session_start();
if (!isset($_SESSION["id_u"])) {
    header("Location: ../index.php");
    exit;
}
$mensaje = isset($_GET["mensaje"]) ? $_GET["mensaje"] : "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi perfil - Aplicación Web</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <div class="barra">
        <span class="titulo-barra">Aplicación Web</span>
        <span class="usuario-barra">
            <?php if (isset($_SESSION["foto_u"]) && $_SESSION["foto_u"] != "") { ?>
                <img src="../fotos/<?php echo $_SESSION["foto_u"]; ?>" alt="Foto de perfil" class="foto-menu">
            <?php } else { ?>
                <span class="foto-letra"><?php echo strtoupper(substr($_SESSION["clave_u"], 0, 1)); ?></span>
            <?php } ?>
            <?php echo $_SESSION["clave_u"]; ?> (<?php echo $_SESSION["perfil"]; ?>)
            | <a href="../logout.php">Cerrar sesión</a>
        </span>
    </div>

    <div class="contenedor">
        <h1>Mi perfil</h1>
        <p>Usuario: <strong><?php echo $_SESSION["clave_u"]; ?></strong></p>
        <p>Perfil: <strong><?php echo $_SESSION["perfil"]; ?></strong></p>

        <?php if ($mensaje == "sinfoto") { ?>
            <p class="error">Elige una foto antes de subirla.</p>
        <?php } elseif ($mensaje == "tipo") { ?>
            <p class="error">Solo se aceptan fotos jpg, jpeg, png o webp.</p>
        <?php } elseif ($mensaje == "grande") { ?>
            <p class="error">La foto no debe pesar mas de 2 MB.</p>
        <?php } elseif ($mensaje == "error") { ?>
            <p class="error">No se pudo subir la foto, intentalo de nuevo.</p>
        <?php } ?>

        <h2>Subir foto de perfil</h2>
        <form action="usuarioCont.php?accion=subirFoto" method="post" enctype="multipart/form-data">
            <label for="foto">Elige tu foto (jpg, png o webp, maximo 2 MB):</label>
            <input type="file" name="foto" id="foto" accept=".jpg,.jpeg,.png,.webp" required>
            <br><br>
            <button type="submit">Subir foto</button>
        </form>

        <p><a href="../principal.php">Volver al menú</a></p>
    </div>
</body>
</html>
