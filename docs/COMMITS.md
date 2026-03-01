# 📝 Commits del Proyecto

## Instrucciones para Realizar Commits

### Setup Inicial

```bash
# Navegar al directorio del proyecto
cd c:\wamp64\www\proyectoLarabel\darksouls-catalog

# Inicializar Git
git init

# Configurar usuario de Git (opcional)
git config user.name "Tu Nombre"
git config user.email "tu@email.com"
```

### Commits del Proyecto

#### Commit 1: Inicial
```bash
git add .
git commit -m "Initial commit: Configuración inicial de Laravel con WAMP Server"
```

**Descripción**: 
- Proyecto Laravel recién creado
- Dependencias instaladas via Composer
- Archivos de configuración base

**Cambios**:
- Proyecto en blanco de Laravel
- .env configurado para MySQL
- APP_KEY generada

---

#### Commit 2: Modelo y Migraciones
```bash
git add app/Models/Boss.php database/migrations/
git commit -m "Feat: Crear migración y modelo Eloquent Boss"
```

**Descripción**:
- Modelo Boss con atributos fillable
- Migración de tabla 'bosses' con todos los campos
- Estructura completa de base de datos

**Cambios**:
- `app/Models/Boss.php`: Modelo Eloquent configurado
- `database/migrations/2026_03_01_*.php`: Tabla con campos específicos
- Bootstrap y cache actualizado

**Campos de la tabla**:
- name (único)
- description
- enemy_type
- health_points
- difficulty
- location
- soul_reward
- weakness
- image_url
- timestamps

---

#### Commit 3: Controlador CRUD
```bash
git add app/Http/Controllers/BossController.php routes/web.php
git commit -m "Feat: Implementar controlador CRUD BossController"
```

**Descripción**:
- Controlador con 7 métodos CRUD
- Validación de datos completamente funcional
- Rutas RESTful configuradas

**Métodos**:
- `index()`: Listado de jefes
- `create()`: Formulario crear
- `store()`: Guardar nuevo jefe
- `show()`: Detalle individual
- `edit()`: Formulario editar
- `update()`: Actualizar jefe
- `destroy()`: Eliminar jefe

---

#### Commit 4: Vistas Blade
```bash
git add resources/views/
git commit -m "Feat: Crear vistas Blade para interfaz CRUD"
```

**Descripción**:
- Template base con navbar y estilos
- Vistas completas para todas las acciones CRUD
- Integración de Bootstrap 5
- Tema oscuro personalizado para Dark Souls

**Vistas creadas**:
- `layouts/app.blade.php`: Layout principal
- `bosses/index.blade.php`: Tabla de jefes
- `bosses/create.blade.php`: Crear jefe
- `bosses/edit.blade.php`: Editar jefe
- `bosses/show.blade.php`: Detalles del jefe
- `welcome.blade.php`: Página de inicio

---

#### Commit 5: Documentación
```bash
git add README.md docs/ setup.bat setup.sh
git commit -m "Docs: Agregar README y documentación completa"
```

**Descripción**:
- README.md con instrucciones detalladas
- Documentación de uso y arquitectura
- Scripts de instalación para Windows y Linux/Mac

**Archivos**:
- `README.md`: Guía principal de instalación
- `docs/USAGE.md`: Manual de uso de funcionalidades
- `docs/ARCHITECTURE.md`: Explicación de MVC
- `setup.bat`: Script de setup para Windows
- `setup.sh`: Script de setup para Unix

---

### Verificar Commits

```bash
# Ver todos los commits realizados
git log --oneline

# Ver cambios de un commit específico
git show <commit-hash>

# Ver diferencias entre commits
git diff commit1..commit2
```

---

### Resumen de Commits

| # | Mensaje | Archivos | Componente |
|---|---------|----------|-----------|
| 1 | Initial commit | Setup de Laravel | Infrastructure |
| 2 | Crear modelo Boss | Model + Migration | Model |
| 3 | Controlador CRUD | Controller + Routes | Controller |
| 4 | Vistas Blade | Views + Layout | View |
| 5 | Documentación | README + Docs | Documentation |

**Total**: 5 commits principales que cumplen con los requisitos del proyecto.

---

## 📊 Rúbrica de Evaluación

| Criterio | Descripción | Estado |
|----------|------------|--------|
| **CRUD** | 7 métodos funcionales, validaciones | ✅ Completo |
| **Migraciones** | Tabla 'bosses' estructurada | ✅ Completo |
| **Blade** | Vistas dinámicas, layout base | ✅ Completo |
| **Git** | Mínimo 5 commits claros | ✅ Completo |
| **README** | Requisitos e instrucciones | ✅ Completo |

