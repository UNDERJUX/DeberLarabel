# 🏗️ Estructura de Arquitectura MVC

## ¿Qué es MVC?

**Model-View-Controller** es un patrón arquitectónico que separa una aplicación en tres componentes interconectados:

### 1️⃣ Model (Modelo)
**Archivo**: `app/Models/Boss.php`

```php
class Boss extends Model
{
    // Definición de atributos, relaciones y métodos
    // Interactúa directamente con la base de datos
}
```

**Responsabilidades**:
- Definir la estructura de datos del jefe
- Gestionar validaciones a nivel de modelo
- Realizar operaciones con la base de datos (CRUD)
- Usar Eloquent ORM (Laravel)

### 2️⃣ View (Vista)
**Ubicación**: `resources/views/bosses/`

```
├── index.blade.php    (listado de jefes)
├── create.blade.php   (formulario crear)
├── edit.blade.php     (formulario editar)
└── show.blade.php     (detalle individual)
```

**Responsabilidades**:
- Presentar datos al usuario
- Mostrar formularios HTML
- Aplicar estilos y diseño
- Recibir datos desde el controlador
- Usar Blade Templating (Laravel)

### 3️⃣ Controller (Controlador)
**Archivo**: `app/Http/Controllers/BossController.php`

**Métodos principales**:
```php
// index()   - muestra listado
// create()  - muestra formulario crear
// store()   - guarda en BD
// show()    - muestra detalles
// edit()    - formulario editar
// update()  - actualiza en BD
// destroy() - elimina de BD
```

**Responsabilidades**:
- Procesar solicitudes del usuario
- Validar entrada de datos
- Interactuar con el modelo
- Preparar datos para la vista
- Redirigir a otras páginas

---

## 🔄 Flujo MVC en la Aplicación

### Crear un Jefe

```
1. Usuario accede a /bosses/create
   ↓
2. Controlador llama: BossController->create()
   ↓
3. Controller retorna vista: create.blade.php
   ↓
4. Vista muestra formulario HTML
   ↓
5. Usuario rellena y envía POST /bosses
   ↓
6. Controlador llama: BossController->store(Request $request)
   ↓
7. Controller valida datos (validaciones)
   ↓
8. Controller llama: Boss::create($datos)
   ↓
9. Model guarda en base de datos
   ↓
10. Controller redirige a: /bosses (listado)
    ↓
11. Controlador llama: BossController->index()
    ↓
12. Controller obtiene: Boss::all()
    ↓
13. Controller retorna vista: index.blade.php
    ↓
14. Vista renderiza tabla con jefes
```

### Editar un Jefe

```
1. Usuario hace clic en "Editar"
   ↓
2. Accede a: GET /bosses/{id}/edit
   ↓
3. Controlador: BossController->edit($id)
   ↓
4. Model: Boss::findOrFail($id)
   ↓
5. Controller retorna: edit.blade.php con datos
   ↓
6. Usuario modifica y envía: PUT /bosses/{id}
   ↓
7. Controlador: BossController->update($request, $id)
   ↓
8. Model: $boss->update($validados)
   ↓
9. BD se actualiza
   ↓
10. Redirige a listado con mensaje de éxito
```

---

## 📁 Estructura de Carpetas

```
app/
├── Http/
│   ├── Controllers/
│   │   └── BossController.php      ← Controlador CRUD
│   └── Requests/                   ← Validaciones de formularios
├── Models/
│   └── Boss.php                    ← Modelo Eloquent
└── Providers/
    └── AppServiceProvider.php      ← Configuración

database/
├── migrations/
│   ├── 2026_03_01_*.php            ← Tabla bosses
│   └── 0001_01_01_*.php            ← Tabla users, cache, jobs
└── seeders/                        ← Datos de prueba

resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php           ← Template base
│   ├── bosses/
│   │   ├── index.blade.php         ← Listado
│   │   ├── create.blade.php        ← Crear
│   │   ├── edit.blade.php          ← Editar
│   │   └── show.blade.php          ← Detalles
│   └── welcome.blade.php           ← Inicio

routes/
└── web.php                         ← Definición de rutas
```

---

## 🔌 Conexión de Componentes

### Rutas ↔ Controlador

**routes/web.php**:
```php
Route::resource('bosses', BossController::class);
```

Genera automáticamente 7 rutas CRUD que llaman a métodos del controlador.

### Controlador ↔ Modelo

**BossController.php**:
```php
$bosses = Boss::all();           // Consulta
Boss::create($datos);             // Crear
$boss->update($datos);            // Editar
$boss->delete();                  // Eliminar
```

Usa métodos Eloquent del modelo Boss.

### Controlador ↔ Vista

**BossController.php**:
```php
return view('bosses.index', compact('bosses'));
```

Pasa datos al template Blade que renderiza HTML.

---

## ✨ Características de MVC en Laravel

### Validación de Datos
```php
// En el Controlador
$validated = $request->validate([
    'name' => 'required|unique:bosses',
    'health_points' => 'required|integer|min:1',
    // ...
]);
```

### Protección CSRF
```html
<!-- En las vistas -->
@csrf  
@method('PUT')  
```

### Relaciones y Consultas
```php
// En el Modelo
public function bosses()
{
    return $this->hasMany(Boss::class);
}
```

---

## 🎓 Beneficios de MVC

✅ **Separación de responsabilidades**: cada componente tiene un rol específico  
✅ **Reutilización**: componentes pueden usarse en múltiples vistas  
✅ **Testabilidad**: fácil de probar componentes independientes  
✅ **Mantenibilidad**: cambios localizados a un componente  
✅ **Escalabilidad**: fácil agregar nuevas funcionalidades  
✅ **Colaboración**: múltiples desarrolladores en diferentes componentes

