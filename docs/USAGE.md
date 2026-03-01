# 📋 Instrucciones de Uso - Catálogo de Jefes de Dark Souls

## 🎮 Funcionalidades Principales

### 1. Página de Inicio ✨
- Bienvenida a la aplicación
- Descripción de características
- Enlaces rápidos al catálogo

### 2. Ver Catálogo 📖
**URL**: `http://localhost:8000/bosses` (o `/bosses` en WAMP)

**Acciones disponibles**:
- 📊 Ver tabla completa de jefes
- 👁️ Ver detalles individuales
- ✏️ Editar información
- 🗑️ Eliminar jefes
- ➕ Crear nuevos jefes

### 3. Crear Jefe ➕
**URL**: `http://localhost:8000/bosses/create`

**Campos requeridos:**
- **Nombre**: Único, máximo 255 caracteres
- **Descripción**: Texto detallado sobre el jefe
- **Tipo de Enemigo**: Clasificación (ej: Humanoid, Beast, Dragon)
- **Puntos de Vida**: Número positivo
- **Dificultad**: Seleccionar de opciones
- **Ubicación**: Área de Dark Souls
- **Recompensa (Almas)**: Cantidad de almas al derrotar
- **Debilidad** (Opcional): Punto débil del jefe
- **URL de Imagen** (Opcional): Enlace a imagen

### 4. Ver Detalles 👁️
**URL**: `http://localhost:8000/bosses/{id}`

Muestra:
- Imagen del jefe (si existe)
- Descripción completa
- Todas las estadísticas
- Botones de edición y eliminación

### 5. Editar Jefe ✏️
**URL**: `http://localhost:8000/bosses/{id}/edit`

- Permite modificar todos los campos
- Mismas validaciones que crear

### 6. Eliminar Jefe 🗑️
- Confirmación de eliminación
- Eliminación permanente de la base de datos

---

## 📊 Dificultades Disponibles

| Nivel | Descripción |
|-------|------------|
| Easy | Fácil, adecuado para principiantes |
| Medium | Medio, desafío moderado |
| Hard | Difícil, requiere estrategia |
| Very Hard | Muy difícil, máximo desafío |

---

## 💾 Almacenamiento

Todos los datos se guardan automáticamente en la base de datos MySQL:
- **Base de Datos**: `darksouls_catalog`
- **Tabla Principal**: `bosses`

---

## 🎯 Casos de Uso Sugeridos

1. **Crear catálogo completo** de jefes del juego
2. **Documentar estrategias** en las descripciones
3. **Compartir información** con otros jugadores
4. **Registrar puntos débiles** y tácticas
5. **Llevar récord** de jefes derrotados

---

## ⚠️ Validaciones y Límites

- Nombres de jefes deben ser únicos
- Máximo 191 caracteres en campos de texto corto
- Puntos de vida deben ser números positivos
- URLs deben ser válidas (si se proporcionan)
- Los campos requeridos no pueden estar vacíos

