# AVS.03.06.01 Inicio de sesión para usuarios

Sistema básico de inicio de sesión con PHP y MySQL, con manejo de sesiones y subida de foto de perfil.

## Estructura de archivos (Imagen 1 de la actividad)

```
AVS_03_06_01/
├── conexion/
│   └── conexion.php      Conexión PDO a la base bd_awmixto
├── productos/
│   └── README.md         Módulo de productos de la práctica anterior
├── usuario/
│   ├── Usuario.php       Modelo de la tabla usuarios
│   ├── usuarioCont.php   Controlador (subir foto de perfil)
│   └── perfil.php        Página protegida para subir la foto
├── css/
│   └── estilos.css
├── fotos/                Aquí se guardan las fotos de perfil subidas
├── bd_awmixto.sql        Script de la base de datos
├── index.php             Formulario de inicio de sesión
├── login.php             Valida al usuario y crea la sesión
├── logout.php            Cierra la sesión
└── principal.php         Menú principal (página protegida)
```

## Instalación

1. Enciende Apache y MySQL en el Panel de Control de XAMPP.
2. Copia la carpeta `AVS_03_06_01` en `C:\xampp\htdocs`.
3. Abre phpMyAdmin (http://localhost/phpmyadmin), pestaña Importar, elige `bd_awmixto.sql` y dale en Importar.
4. Abre en el navegador: http://localhost/AVS_03_06_01/index.php

## Usuarios de prueba

| Usuario | Contraseña | Perfil |
|---|---|---|
| admin | admin123 | Administrador |
| cristian | 1234 | Usuario |

## Pruebas en el navegador

1. Inicio de sesión: entra con admin / admin123 y se muestra el menú principal.
2. Control de acceso: sin iniciar sesión, abrir http://localhost/AVS_03_06_01/principal.php regresa al inicio de sesión.
3. Foto de perfil: en el menú, "Mi perfil", elige una foto jpg/png/webp de máximo 2 MB y súbela; la foto aparece en la barra del menú.
4. Cierre de sesión: en la barra del menú, "Cerrar sesión", y se regresa a la pantalla de inicio de sesión.

## Video

El video de la demostración (máximo 5 minutos) va en un enlace público de Google Drive o YouTube. La URL se pone en el reporte, en el apartado del video.
