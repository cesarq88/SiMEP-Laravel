# SiMEP
Sistema de Monitoreo y Evaluación Permanente. Refactorización académica del sistema PHP a Laravel. Permite consultar proyectos asignados, objetivos, indicadores y actividades, registrar avances individuales o múltiples, gestionar los adjuntos y consultar los informes de UEPEP.

## Instalación local en Windows
Se requiere PHP 8.3 compatible con Composer, la extensión pdo_mysql, Composer 2 y MySQL (XAMPP). Los recursos visuales se sirven desde public/.

1. Descargá y descomprimí el repositorio. Abrí PowerShell en la carpeta que contiene artisan y composer.json.
2. Iniciá MySQL. En phpMyAdmin creá una base vacía llamada simep e importá el simep.sql original de la materia. Si ya tenés esa base importada, reutilizala. El volcado se entrega por canal privado porque contiene datos de usuarios. Las migraciones de la plantilla Laravel no crean las tablas de SiMEP.
3. Creá tu configuración local:

   ```powershell
   Copy-Item .env.example .env
   ```

   En .env ajustá DB_PORT al puerto que muestra XAMPP y completá DB_USERNAME y DB_PASSWORD con tus credenciales locales. El ejemplo usa 127.0.0.1, puerto 3307, base simep, usuario root y contraseña vacía. La sesión y la caché usan archivos.
4. Instalá las dependencias, generá la clave propia de esta instalación e iniciá el servidor:

   ```powershell
   composer install
   php artisan key:generate
   php artisan serve
   ```

5. Abrí http://127.0.0.1:8000 e ingresá con un usuario habilitado de la base de la materia. En los siguientes arranques basta con iniciar MySQL y ejecutar php artisan serve.

## Alcance
El tipo 6 consulta los proyectos asignados, el historial y los informes. Las cargas y bajas se habilitan según el tipo de usuario. Los archivos nuevos se guardan en storage/app/private/fuenteValidacion/. El volcado SQL contiene referencias a los adjuntos históricos; su descarga requiere disponer también de los archivos físicos.
