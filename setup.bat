@echo off
REM Configuración rápida del proyecto Dark Souls Catalog

echo.
echo ===============================================
echo    CATALOGO DE JEFES - DARK SOULS
echo    Script de Configuración 
echo ===============================================
echo.

REM Obtener ruta de interés
set PHP_PATH=C:\wamp64\bin\php\php8.4.15\php.exe
set MYSQL_PATH=C:\wamp64\bin\mysql\mysql8.4.7\bin\mysql.exe

echo [1] Verificando PHP...
if exist "%PHP_PATH%" (
    echo ✓ PHP encontrado
) else (
    echo ✗ PHP NO encontrado. Verifica la ruta.
    pause
    exit /b 1
)

echo.
echo [2] Verificando Composer...
if exist "composer.phar" (
    echo ✓ Composer encontrado
) else (
    echo ✗ Composer NO encontrado. Descargando...
    "%PHP_PATH%" -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
    "%PHP_PATH%" composer-setup.php
    del composer-setup.php
    echo ✓ Composer instalado
)

echo.
echo [3] Instalando dependencias (composer install)...
"%PHP_PATH%" composer.phar install

echo.
echo [4] Generando clave de aplicación...
"%PHP_PATH%" artisan key:generate

echo.
echo [5] Verificando base de datos...
"%MYSQL_PATH%" -u root -e "CREATE DATABASE IF NOT EXISTS darksouls_catalog DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

echo.
echo [6] Ejecutando migraciones...
"%PHP_PATH%" artisan migrate

echo.
echo ===============================================
echo ✓ ¡Configuración completada!
echo ===============================================
echo.
echo Para iniciar el servidor, ejecuta:
echo   %PHP_PATH% artisan serve --port=8000
echo.
echo Luego accede a: http://localhost:8000
echo.
pause
