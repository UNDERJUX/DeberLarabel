# 📤 GUÍA PARA SUBIR A GITHUB

## Paso 1: Crear Repositorio en GitHub

1. Ir a https://github.com/new
2. Nombre: `darksouls-catalog`
3. Descripción: "Catálogo de Jefes de Dark Souls con Laravel"
4. Seleccionar: Public (si quieres que sea público)
5. Hacer clic en "Create repository"

**NO** selecciones:
- Add a README file
- Add .gitignore
- Choose a license

---

## Paso 2: Configurar Git Localmente

```bash
# Navegar al proyecto
cd c:\wamp64\www\proyectoLarabel\darksouls-catalog

# Inicializar Git (si no está inicializado)
git init

# Configurar usuario (una sola vez)
git config user.name "Tu Nombre"
git config user.email "tu.email@example.com"

# Ver configuración
git config --list
```

---

## Paso 3: Agregar Remote de GitHub

Reemplaza `TU_USUARIO` con tu nombre de usuario de GitHub:

```bash
git remote add origin https://github.com/TU_USUARIO/darksouls-catalog.git
```

Verificar:
```bash
git remote -v
# Debería mostrar dos líneas con origin
```

---

## Paso 4: Crear Los 5+ Commits

### Commit 1: Setup Inicial
```bash
git add .
git commit -m "Initial commit: Configuración de Laravel y WAMP Server

- Proyecto Laravel 11 creado
- Dependencias instaladas via Composer
- .env configurado para MySQL
- APP_KEY generada
- Base de datos darksouls_catalog creada"
```

### Commit 2: Model y Migration
```bash
git add app/Models/Boss.php database/migrations/
git commit -m "Feat: Crear migración y modelo Eloquent Boss

- Modelo Boss con atributos fillable
- Tabla bosses con 9 campos
- Timestamps y índices incluidos
- AppServiceProvider configurado para string length"
```

### Commit 3: Controlador CRUD
```bash
git add app/Http/Controllers/BossController.php routes/web.php
git commit -m "Feat: Implementar controlador CRUD BossController

- 7 métodos CRUD (index, create, store, show, edit, update, destroy)
- Validación completa de datos
- Rutas RESTful configuradas
- Manejo de errores y redirecciones"
```

### Commit 4: Vistas Blade
```bash
git add resources/views/
git commit -m "Feat: Crear vistas Blade para interfaz CRUD

- Template base con navbar y estilos Bootstrap 5
- Vista index.blade.php con tabla de jefes
- Formulario create.blade.php para nuevos jefes
- Formulario edit.blade.php para editar
- Página show.blade.php con detalles
- Página welcome.blade.php actualizada"
```

### Commit 5: Documentación
```bash
git add README.md docs/ QUICKSTART.md PROJECT_SUMMARY.md setup.bat setup.sh
git commit -m "Docs: Agregar documentación completa del proyecto

- README.md con instrucciones de instalación
- docs/USAGE.md con manual de uso
- docs/ARCHITECTURE.md explicando MVC
- docs/COMMITS.md con historial
- docs/TESTING.md con guía de testing
- QUICKSTART.md para inicio rápido
- PROJECT_SUMMARY.md resumen ejecutivo
- Scripts setup.bat y setup.sh"
```

### Commits Adicionales (Opcional)

```bash
# Si quieres más commits:
git add database/seeders/
git commit -m "Feat: Agregar seeders con datos de ejemplo

- BossSeeder con 10 jefes de Dark Souls
- DatabaseSeeder configurable"
```

---

## Paso 5: Push a GitHub

### Primera vez (configurar rama principal):
```bash
git branch -M main
git push -u origin main
```

### Siguientes veces:
```bash
git push
```

---

## Paso 6: Verificar en GitHub

1. Ir a https://github.com/TU_USUARIO/darksouls-catalog
2. Verificar que todos los commits aparezcan
3. Ver que los archivos estén ahí

---

## 🔗 URLs Importantes

Después de publicar:

| Item | URL |
|------|-----|
| Repositorio | https://github.com/TU_USUARIO/darksouls-catalog |
| Commits | https://github.com/TU_USUARIO/darksouls-catalog/commits |
| Releases | https://github.com/TU_USUARIO/darksouls-catalog/releases |
| README | Se mostra automáticamente |

---

## 📝 Cambiar .gitignore si es necesario

Ya está configurado, pero si quieres modificar:

```bash
# Ver .gitignore actual
cat .gitignore

# Agregar más exclusiones si es necesario
echo "*.log" >> .gitignore
git add .gitignore
git commit -m "Config: Actualizar .gitignore"
```

---

## 🔐 Casos Avanzados

### Si necesitas cambiar la URL del remote

```bash
git remote set-url origin https://github.com/NUEVO_USUARIO/nuevo-repo.git
```

### Si quieres clonar después en otra máquina

```bash
git clone https://github.com/TU_USUARIO/darksouls-catalog.git
cd darksouls-catalog
composer install
php artisan key:generate
# ... resto de setup
```

### Si quieres hacer un commit pero no cambiaste nada

```bash
git commit --allow-empty -m "Este es un commit vacío"
```

---

## ✅ Checklist Final

- [ ] Cuenta GitHub creada
- [ ] Repositorio público creado en GitHub
- [ ] Git inicializado localmente
- [ ] Usuario Git configurado
- [ ] Remote origin agregado
- [ ] 5 commits realizados
- [ ] Push completado
- [ ] Cambios visibles en GitHub.com
- [ ] README se muestra en la página principal
- [ ] Todos los archivos están presentes

---

## 🎯 Resultado Final

Tu repositorio en GitHub mostrará:

```
📦 darksouls-catalog
├── 📝 README.md (con insstructions)
├── 🚀 QUICKSTART.md
├── 📊 PROJECT_SUMMARY.md
├── 🎯 setup.bat / setup.sh
├── 📁 app/
├── 📁 database/
├── 📁 resources/views/
├── 📁 docs/
└── ... (otros archivos Laravel)
```

**Commits visibles**:
1. Initial setup
2. Model & Migration
3. CRUD Controller
4. Blade Views
5. Documentation
6. (Seeders si lo hiciste)

---

**¡Tu proyecto estará listo para ser evaluado en GitHub!** 🎉

