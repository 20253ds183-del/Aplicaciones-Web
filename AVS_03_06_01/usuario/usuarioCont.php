<?php
// usuario/usuarioCont.php
// Controlador de usuarios: recibe los datos del formulario
// y decide que accion hacer (subir la foto de perfil).
session_start();
require_once "Usuario.php";

// Si no hay sesion, no se puede hacer nada aqui.
if (!isset($_SESSION["id_u"])) {
    header("Location: ../index.php");
    exit;
}

$accion = isset($_GET["accion"]) ? $_GET["accion"] : "";

if ($accion == "subirFoto") {
    subirFoto();
}

// Sube la foto de perfil y la guarda en la carpeta fotos/.
// Solo se aceptan jpg, jpeg, png y webp de maximo 2 MB.
function subirFoto() {
    $usuario = new Usuario();
    $id = $_SESSION["id_u"];

    // Si no se eligio archivo, se regresa con aviso.
    if (!isset($_FILES["foto"]) || $_FILES["foto"]["error"] != 0) {
        header("Location: perfil.php?mensaje=sinfoto");
        exit;
    }

    $archivo = $_FILES["foto"];
    $nombre = $archivo["name"];
    $tamano = $archivo["size"];
    $temporal = $archivo["tmp_name"];

    // Se saca la extension en minusculas.
    $partes = explode(".", $nombre);
    $extension = strtolower(end($partes));
    $permitidas = array("jpg", "jpeg", "png", "webp");

    if (!in_array($extension, $permitidas)) {
        header("Location: perfil.php?mensaje=tipo");
        exit;
    }

    if ($tamano > 2 * 1024 * 1024) {
        header("Location: perfil.php?mensaje=grande");
        exit;
    }

    // Nombre unico para que no se pise con otra foto.
    $nuevoNombre = "foto_" . $id . "_" . time() . "." . $extension;
    $destino = "../fotos/" . $nuevoNombre;

    if (move_uploaded_file($temporal, $destino)) {
        // Se borra la foto anterior, si tenia una.
        $datos = $usuario->buscarPorId($id);
        if ($datos && $datos["foto_u"] != "" && file_exists("../fotos/" . $datos["foto_u"])) {
            unlink("../fotos/" . $datos["foto_u"]);
        }
        // Se guarda el nombre en la base y en la sesion.
        $usuario->actualizarFoto($id, $nuevoNombre);
        $_SESSION["foto_u"] = $nuevoNombre;
        header("Location: ../principal.php?mensaje=foto");
    } else {
        header("Location: perfil.php?mensaje=error");
    }
    exit;
}
