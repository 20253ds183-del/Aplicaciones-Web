<?php
// logout.php
// Cierre de sesion: se borran todos los datos de la sesion,
// se destruye y se regresa a la pantalla de inicio de sesion.
session_start();
session_unset();
session_destroy();
header("Location: index.php");
exit;
