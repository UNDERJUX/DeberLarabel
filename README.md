# 🗡️ Catálogo de Jefes de Dark Souls

## 📋 Descripción

Aplicación web desarrollada con **Laravel** que permite gestionar un catálogo interactivo de jefes del videojuego **Dark Souls**. Implementa una arquitectura **MVC** completa con operaciones CRUD, migraciones de base de datos y vistas dinámicas con Blade.

### Características
- ✅ CRUD completo para gestión de jefes
- ✅ Migraciones de base de datos estructuradas
- ✅ Modelo Eloquent ORM
- ✅ Vistas dinámicas con Blade
- ✅ Validación de datos
- ✅ Interfaz responsiva con Bootstrap 5
- ✅ Control de versiones con Git

---

## 📦 Requisitos Previos

Asegúrate de tener instalado lo siguiente en tu sistema:

- **PHP >= 8.0** 
  - Recomendado: PHP 8.4.15 (WAMP Server)
  - Extensiones necesarias: `PDO`, `MySQL`, `JSON`, `Fileinfo`
  
- **Composer** >= 2.0
  - Descargable desde: https://getcomposer.org/

- **MySQL 8.0+** o **MariaDB**
  - Incluido en WAMP Server
  
- **Git** (Opcional, para control de versiones)
  - Descargable desde: https://git-scm.com/

---

## 🚀 Pasos de Instalación

### 1. Clonar o Descargar el Proyecto

```bash
# Si tienes Git instalado
git clone <url-del-repositorio>
cd darksouls-catalog

# O descargar el archivo ZIP y extraer
cd darksouls-catalog
```

### 2. Instalar Dependencias

```bash
composer install
```

### 3. Configurar el Archivo `.env`

```bash
# Copiar el archivo de ejemplo
copy .env.example .env
```

**Configurar la base de datos en `.env`:**

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=darksouls_catalog
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generar Clave de Aplicación

```bash
php artisan key:generate
```

### 5. Crear la Base de Datos

```bash
# Opción 1: Desde MySQL/MariaDB
mysql -u root

# En el prompt de MySQL:
CREATE DATABASE darksouls_catalog DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### 6. Ejecutar Migraciones

```bash
php artisan migrate
```

---

## 🎮 Ejecución del Servidor Local

### Opción 1: Usando PHP Built-in Server

```bash
php artisan serve

# El servidor estará disponible en: http://localhost:8000
```

### Opción 2: Usando WAMP Server

1. Asegurate que WAMP esté iniciado
2. Accede desde el navegador: http://localhost/darksouls-catalog/public/

---

## 📝 Uso de la Aplicación

### Ver Catálogo
- Haz clic en **"Catálogo"** en la barra de navegación
- Visualiza todos los jefes registrados en una tabla

### Crear Nuevo Jefe
1. Haz clic en **"Nuevo Jefe"** o **"➕ Agregar Jefe"**
2. Completa el formulario con todos los campos
3. Haz clic en **"💾 Guardar Jefe"**

### Ver Detalles de un Jefe
- En la tabla, haz clic en **"👁️ Ver"**

### Editar un Jefe
- Haz clic en **"✏️ Editar"** y modifica los datos

### Eliminar un Jefe
- Haz clic en **"🗑️ Eliminar"** y confirma

---

## 🗂️ Estructura del Proyecto

```
darksouls-catalog/
├── app/Http/Controllers/BossController.php
├── app/Models/Boss.php
├── database/migrations/
│   └── 2026_03_01_003648_create_bosses_table.php
├── resources/views/bosses/
│   ├── index.blade.php
│   ├── show.blade.php
│   ├── create.blade.php
│   └── edit.blade.php
├── resources/views/layouts/app.blade.php
├── routes/web.php
├── .env
├── composer.json
└── README.md
```

---

## 🔄 Control de Versiones (Git)

```bash
git init
git add .
git commit -m "Initial commit: Configuración inicial de laravel"
git commit -m "Feat: Crear migración y modelo de Boss"
git commit -m "Feat: Implementar controlador CRUD BossController"
git commit -m "Feat: Crear vistas Blade para CRUD"
git commit -m "Docs: Agregar README con instrucciones"

# Ver historial
git log --oneline
```

---

## 📚 Recursos Útiles

- **Documentación de Laravel**: https://laravel.com/docs
- **Eloquent ORM**: https://laravel.com/docs/eloquent
- **Blade Templating**: https://laravel.com/docs/blade
- **Migraciones**: https://laravel.com/docs/migrations

---

## 👨‍💻 Autor

Proyecto desarrollado como actividad educativa para introducir Laravel y arquitectura MVC.

**Fecha de Creación**: Febrero 2026

---

## 📄 Licencia

Este proyecto está bajo licencia MIT.
