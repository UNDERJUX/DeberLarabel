#!/bin/bash
# Script para iniciar el servidor Laravel en Linux/Mac

echo "================================"
echo "CATALOGO DE JEFES - DARK SOULS"
echo "================================"
echo ""

# Verificar si PHP está disponible
if ! command -v php &> /dev/null; then
    echo "✗ PHP no está instalado. Por favor, instala PHP primero."
    exit 1
fi

echo "✓ PHP encontrado: $(php -v | head -1)"
echo ""

# Verificar Composer
if [ ! -f "composer.json" ]; then
    echo "✗ composer.json no encontrado. Asegúrate de estar en el directorio del proyecto."
    exit 1
fi

echo ""
echo "[1] Instalando dependencias..."
composer install

echo ""
echo "[2] Generando clave de aplicación..."
php artisan key:generate

echo ""
echo "[3] Ejecutando migraciones..."
php artisan migrate

echo ""
echo "================================"
echo "✓ ¡Configuración completada!"
echo "================================"
echo ""
echo "Para iniciar el servidor, ejecuta:"
echo "  php artisan serve"
echo ""
echo "Luego accede a: http://localhost:8000"
echo ""
