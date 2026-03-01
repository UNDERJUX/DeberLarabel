# 🚀 GUÍA RÁPIDA DE INICIO

## ⏱️ Instalación en 5 Minutos

### Paso 1: Descargar/Clonar el Proyecto
```bash
cd c:\wamp64\www\proyectoLarabel
# O descargar el archivo ZIP
```

### Paso 2: Instalar Dependencias (2 minutos)
```bash
composer install
```

### Paso 3: Configurar Base de Datos (1 minuto)
```bash
# Crear base de datos
mysql -u root
CREATE DATABASE darksouls_catalog DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

# (O ejecutar en artisan)
php artisan migrate
```

### Paso 4: Generar Clave
```bash
php artisan key:generate
```

### Paso 5: Iniciar Servidor (30 segundos)
```bash
php artisan serve
```

✅ **¡Listo!** → http://localhost:8000

---

## 📊 Comandos Útiles

```bash
# Ver todas las rutas
php artisan route:list

# Crear nueva migración
php artisan make:migration nombre_tabla

# Ejecutar migraciones
php artisan migrate

# Revertir última migración
php artisan migrate:rollback

# Cargar datos de prueba
php artisan db:seed

# Abrir tinker (consola interactive)
php artisan tinker

# Limpiar cache
php artisan cache:clear

# Listar modelos
php artisan model:list
```

---

## 🎯 URLs Principales

| Cliente | URL |
|---------|-----|
| Inicio | http://localhost:8000 |
| Catálogo | http://localhost:8000/bosses |
| Crear | http://localhost:8000/bosses/create |
| Ver {id} | http://localhost:8000/bosses/1 |
| Editar {id} | http://localhost:8000/bosses/1/edit |

---

## 📁 Archivos Importantes

| Archivo | Descripción |
|---------|------------|
| `routes/web.php` | Definición de rutas |
| `app/Http/Controllers/BossController.php` | Lógica CRUD |
| `app/Models/Boss.php` | Modelo de datos |
| `resources/views/` | Todas las vistas |
| `database/migrations/` | Esquemas de BD |

---

## 🔧 Requisitos del Sistema

- PHP 8.0+ ✅
- MySQL 8.0+ ✅
- Composer 2.0+ ✅
- NodeJS (opcional)

---

## 📚 Documentación Disponible

```
docs/
├── USAGE.md          ← Cómo usar la aplicación
├── ARCHITECTURE.md   ← Explicación de MVC
├── COMMITS.md        ← Historial de cambios
└── TESTING.md        ← Guía de pruebas
```

---

## ⚠️ Si Hay Errores

### "Command not found: php"
```bash
# Agregar PHP a PATH
$env:Path = "C:\wamp64\bin\php\php8.4.15;" + $env:Path
```

### "Connection refused: MySQL"
```bash
# Iniciar MySQL (en WAMP)
# O específicamente:
C:\wamp64\bin\mysql\mysql8.4.7\bin\mysqld.exe
```

### "CSRF token mismatch"
```bash
# Asegurar que @csrf está en formularios
<form method="POST">
    @csrf
    ...
</form>
```

---

## 🎮 Datos de Prueba

Ejecutar para cargar 10 jefes de ejemplo:
```bash
php artisan db:seed --class=BossSeeder
```

---

## 🌐 WAMP Server Setup

Si usas WAMP Server:

1. **Iniciar WAMP** (todos los servicios verde)
2. **Navegar a**:
   - http://localhost/phpmyadmin/ (para ver BD)
   - http://localhost/darksouls-catalog/public/ (aplicación)

---

**¡Ahora estás listo para usar el catálogo!** 🗡️⚔️
