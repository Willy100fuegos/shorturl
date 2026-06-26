# Sesca.me - URL Shortener

## Descripción

ShortUrl es una aplicación sencilla de acortador de URL desarrollada en PHP puro. Permite a los usuarios autenticarse, crear enlaces cortos y obtener estadísticas básicas (número de clics, fecha de creación). La interfaz ha sido renovada con un **diseño profesional, oscuro y responsivo**, usando conceptos de glassmorphism y animaciones sutiles para ofrecer una experiencia de usuario premium.

## Características principales

- **Autenticación** mediante sesión PHP con credenciales definidas en `db_example.php` (para uso de desarrollo). 
- **Creación de enlaces** con generación automática de códigos cortos y guardado en la base de datos. 
- **Panel de control** que muestra estadísticas de los enlaces creados y permite copiar al portapapeles con un solo clic. 
- **Redirección** inteligente que lleva al usuario al URL original y registra el número de visitas.
- **Diseño UX actualizado**: tema oscuro, tarjetas de información, animaciones suaves y soporte móvil.
- **Código limpio y modular** – la lógica del backend sigue usando PDO para la comunicación con la base de datos.

## Requisitos

- Servidor web con soporte PHP >= 7.4.
- Extensión PDO y controlador MySQL.
- Base de datos MySQL (o MariaDB) disponible.

## Instalación

1. Clona o descarga el repositorio.
2. Copia el archivo `db_example.php` a `db.php` y rellena las credenciales de tu base de datos:
   ```php
   <?php
   $host = 'localhost';
   $db   = 'sesca_me';
   $user = 'tu_usuario';
   $pass = 'tu_contraseña';
   $charset = 'utf8mb4';
   // ... resto de la configuración PDO
   ```
3. Importa el esquema de la base de datos ejecutando el script `schema.sql`:
   ```bash
   mysql -u tu_usuario -p < schema.sql
   ```
4. Asegúrate de que el servidor web apunte al directorio `/sesca.me`.
5. Accede a `http://localhost/sesca.me/login.php` y usa las credenciales definidas en `db_example.php` para iniciar sesión.

## Uso

- **Crear un enlace corto**: en el panel, ingresa la URL completa y pulsa *Crear*. Se mostrará el código corto y un botón *Copiar*.
- **Ver estadísticas**: la tabla del panel muestra clics, código corto y fecha de creación.
- **Redirección**: la ruta `redirect.php?c=AB12` lleva al URL original y aumenta el contador.

## Base de datos

El esquema se encuentra en el archivo `schema.sql`. La tabla principal es `urls`:

| Campo       | Tipo                     | Descripción                              |
|-------------|--------------------------|------------------------------------------|
| `id`        | INT AUTO_INCREMENT PK    | Identificador interno del registro.      |
| `long_url`  | VARCHAR(2048) NOT NULL   | URL original que será acortada.          |
| `short_code`| VARCHAR(10) NOT NULL UNIQUE| Código generado para el enlace corto.   |
| `clicks`    | INT DEFAULT 0            | Número de veces que se ha redirigido.    |
| `created_at`| TIMESTAMP DEFAULT CURRENT_TIMESTAMP | Fecha de creación del registro. |

## Contribuir

1. Fork del repositorio.
2. Crea una rama con tu feature (`git checkout -b feature/nueva-funcionalidad`).
3. Haz commit de tus cambios y abre un Pull Request.
4. Asegúrate de que el estilo de código sigue los estándares del proyecto y que la aplicación funciona en local.

## Licencia

Este proyecto está bajo la licencia MIT. Consulta el archivo `LICENSE` para más detalles.

---

*¡Gracias por compartir este proyecto!*
