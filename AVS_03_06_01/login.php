<?php
// login.php
// Recibe el formulario de inicio de sesion, busca al usuario
// en la base de datos y, si la contrasena es correcta,
// guarda sus datos en la sesion y lo pasa al menu principal.
session_start();
require_once "usuario/Usuario.php";

// Si no llegaron los datos, se regresa al formulario.
if (!isset($_POST["clave_u"]) || !isset($_POST["contra_u"])) {
    header("Location: index.php?error=2");
    exit;
}

$clave = trim($_POST["clave_u"]);
$contra = $_POST["contra_u"];

if ($clave == "" || $contra == "") {
    header("Location: index.php?error=2");
    exit;
}

$usuario = new Usuario();
$datos = $usuario->buscarPorClave($clave);

// La contrasena se guarda en la base con sha1, que da 40 caracteres
// y cabe justo en el campo contra_u varchar(40) de la tabla usuarios.
if ($datos && $datos["contra_u"] == sha1($contra)) {
    // Datos que se guardan en la sesion para todo el sistema.
    $_SESSION["id_u"] = $datos["id_u"];
    $_SESSION["clave_u"] = $datos["clave_u"];
    $_SESSION["perfil"] = $datos["perfil"];
    $_SESSION["perfil_id"] = $datos["perfil_id"];
    $_SESSION["foto_u"] = $datos["foto_u"];
    header("Location: principal.php");
    exit;
}

// Si el usuario no existe o la contrasena esta mal, se regresa.
header("Location: index.php?error=1");
exit;
