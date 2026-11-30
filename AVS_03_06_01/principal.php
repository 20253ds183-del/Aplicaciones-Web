<?php
// principal.php
// Pantalla principal (menu) de la practica anterior.
// Pagina protegida: si no hay sesion, se regresa al inicio de sesion.
// El administrador ve el menu completo; el usuario normal solo
// ve su bienvenida, su perfil y el cierre de sesion.
session_start();
if (!isset($_SESSION["id_u"])) {
    header("Location: index.php");
    exit;
}
$mensaje = isset($_GET["mensaje"]) ? $_GET["mensaje"] : "";
$esAdmin = ($_SESSION["perfil"] == "Administrador");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú principal - Aplicación Web</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="barra">
        <span class="titulo-barra">Aplicación Web</span>
        <span class="usuario-barra">
            <?php if (isset($_SESSION["foto_u"]) && $_SESSION["foto_u"] != "") { ?>
                <img src="fotos/<?php echo $_SESSION["foto_u"]; ?>" alt="Foto de perfil" class="foto-menu">
            <?php } else { ?>
                <span class="foto-letra"><?php echo strtoupper(substr($_SESSION["clave_u"], 0, 1)); ?></span>
            <?php } ?>
            <?php echo $_SESSION["clave_u"]; ?> (<?php echo $_SESSION["perfil"]; ?>)
            | <a href="usuario/perfil.php">Mi perfil</a>
            | <a href="logout.php">Cerrar sesión</a>
        </span>
    </div>

    <div class="contenedor">
        <?php if ($mensaje == "foto") { ?>
            <p class="exito">Tu foto de perfil ya se ve en la barra del menú.</p>
        <?php } ?>

        <h1>Bienvenido, <?php echo $_SESSION["clave_u"]; ?></h1>
        <p>Tu perfil es: <strong><?php echo $_SESSION["perfil"]; ?></strong></p>

        <?php if ($esAdmin) { ?>
            <h2>USUARIOS</h2>
            <ul>
                <li><a href="#">INSERTAR</a></li>
                <li><a href="#">MOSTRAR</a></li>
            </ul>

            <h2>CLIENTES</h2>
            <ul>
                <li><a href="#">INSERTAR</a></li>
                <li><a href="#">MOSTRAR</a></li>
            </ul>

            <h2>PRODUCTOS</h2>
            <ul>
                <li><a href="#">INSERTAR</a></li>
                <li><a href="#">MOSTRAR</a></li>
            </ul>
        <?php } else { ?>
            <p>Este es tu menú. Desde <a href="usuario/perfil.php">Mi perfil</a> puedes subir tu foto para que se vea en la barra de arriba.</p>
        <?php } ?>
    </div>

    <div class="pie">Footer</div>
</body>
</html>
