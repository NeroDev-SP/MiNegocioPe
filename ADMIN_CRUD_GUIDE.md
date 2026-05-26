# Guía Completa del Sistema CRUD de Administración

## 📋 Tabla de Contenidos

1. [Introducción](#introducción)
2. [Arquitectura del Sistema](#arquitectura-del-sistema)
3. [Gestión de Usuarios](#gestión-de-usuarios)
4. [Gestión de Tiendas](#gestión-de-tiendas)
5. [Flujos de Trabajo](#flujos-de-trabajo)
6. [Validaciones](#validaciones)
7. [Sistema de Imágenes por Defecto](#sistema-de-imágenes-por-defecto)
8. [Rutas API](#rutas-api)
9. [Testing](#testing)

---

## Introducción

Este documento describe el sistema completo de administración CRUD (Create, Read, Update, Delete) implementado para **MiNegocio.pe**. El sistema permite a los administradores gestionar usuarios y tiendas desde un panel centralizado.

### Características Principales

- ✅ **CRUD completo de Usuarios** con roles (admin, owner, seller)
- ✅ **CRUD completo de Tiendas** con validaciones de slug y RUC
- ✅ **Creación conjunta** de usuario + tienda desde un solo formulario
- ✅ **Asignación automática** de imágenes por categoría de negocio
- ✅ **Gestión de planes** y suscripciones
- ✅ **Validaciones robustas** (slug único, RUC único, email único)
- ✅ **Soft deletes** para usuarios y tiendas
- ✅ **Upload de imágenes** (logo y hero)
- ✅ **Relaciones Many-to-Many** usuario-tienda

---

## Arquitectura del Sistema

### Controladores

#### `AdminUsersController`
**Ubicación:** `app/Http/Controllers/Admin/AdminUsersController.php`

**Responsabilidades:**
- Gestión CRUD de usuarios
- Creación de usuario + tienda en una transacción
- Toggle de estado activo/inactivo
- Vinculación/desvinculación de tiendas

**Métodos:**
```php
index()          // Lista paginada de usuarios
create()         // Formulario de creación
store()          // Procesar creación (con opción de crear tienda)
show()           // Ver detalles del usuario
edit()           // Formulario de edición
update()         // Actualizar usuario
destroy()        // Eliminar usuario (soft delete)
toggle()         // Activar/desactivar usuario
attachStore()    // Vincular tienda a usuario
detachStore()    // Desvincular tienda de usuario
```

#### `AdminStoreController`
**Ubicación:** `app/Http/Controllers/Admin/AdminStoreController.php`

**Responsabilidades:**
- Gestión CRUD de tiendas
- Upload y gestión de imágenes
- Asignación de imágenes por defecto según categoría
- Gestión de planes y suscripciones
- Vinculación/desvinculación de usuarios

**Métodos:**
```php
index()              // Lista paginada de tiendas
create()             // Formulario de creación
store()              // Procesar creación
show()               // Ver detalles de la tienda
edit()               // Formulario de edición
update()             // Actualizar tienda
destroy()            // Eliminar tienda (soft delete)
toggle()             // Activar/desactivar tienda
updatePlan()         // Cambiar plan de suscripción
attachUser()         // Vincular usuario a tienda
detachUser()         // Desvincular usuario de tienda
assignDefaultImages() // Asignar imágenes por categoría (privado)
```

### Modelos

#### `User`
```php
// Campos principales
id, name, email, password, role, is_active, created_at, updated_at

// Relaciones
hasMany(stores) - Many-to-Many mediante store_user
```

#### `Store`
```php
// Campos principales
id, name, slug, ruc, business_category, address, phone, 
logo_path, hero_image_path, is_active, created_at, updated_at, deleted_at

// Relaciones
belongsToMany(users) - Many-to-Many mediante store_user
hasOne(subscription) - Suscripción activa
hasMany(products)
hasMany(orders)
```

---

## Gestión de Usuarios

### Crear Usuario

**Ruta:** `GET /admin/users/create`

**Vista:** `resources/views/admin/users/create.blade.php`

#### Campos del Formulario

**Datos de Usuario (Obligatorios):**
- `name` - Nombre completo
- `email` - Email único en el sistema
- `role` - admin, owner, o seller
- `password` - Opcional (genera random si no se proporciona)

**Datos de Tienda (Opcionales - checkbox "create_store"):**
- `store_name` - Nombre de la tienda
- `slug` - URL única (auto-generado desde el nombre)
- `ruc` - 11 dígitos numéricos
- `business_category` - restaurante, tienda, farmacia, bodega, otros
- `plan_id` - Plan de suscripción
- `address` - Dirección física
- `phone` - Teléfono de contacto

#### Ejemplo de Uso

```php
POST /admin/users
{
    "name": "Juan Pérez",
    "email": "juan@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "owner",
    "create_store": true,
    "store_name": "Bodega Don Juan",
    "slug": "bodega-don-juan",
    "ruc": "20123456789",
    "business_category": "bodega",
    "plan_id": 1,
    "address": "Av. Los Pinos 123",
    "phone": "999888777"
}
```

### Editar Usuario

**Ruta:** `GET /admin/users/{user}/edit`

**Vista:** `resources/views/admin/users/edit.blade.php`

#### Funcionalidades
- ✅ Actualizar nombre, email, rol
- ✅ Cambiar contraseña (opcional)
- ✅ Ver tiendas asociadas
- ✅ Desvincular tiendas
- ✅ Toggle activo/inactivo
- ✅ Eliminar usuario

### Listar Usuarios

**Ruta:** `GET /admin/users`

**Vista:** `resources/views/admin/users/index.blade.php`

#### Funcionalidades
- ✅ Paginación (20 usuarios por página)
- ✅ Filtros por rol (admin, owner, seller)
- ✅ Búsqueda por nombre/email
- ✅ Ver tiendas asociadas
- ✅ Acciones rápidas (editar, eliminar)

---

## Gestión de Tiendas

### Crear Tienda

**Ruta:** `GET /admin/stores/create`

**Vista:** `resources/views/admin/stores/create.blade.php`

#### Campos del Formulario

**Información Básica:**
- `name` - Nombre de la tienda
- `slug` - URL única (validación regex: `[a-z0-9-]+`)
- `ruc` - RUC único de 11 dígitos
- `business_category` - Categoría del negocio
- `plan_id` - Plan de suscripción inicial

**Información de Contacto:**
- `address` - Dirección (opcional)
- `phone` - Teléfono (opcional)
- `user_id` - Usuario owner (opcional)

**Imágenes:**
- `logo` - Logo de la tienda (max 2MB)
- `hero_image` - Imagen de portada (max 5MB)

#### Auto-generación de Slug

El slug se genera automáticamente desde el nombre con JavaScript:

```javascript
document.getElementById('name').addEventListener('input', function(e) {
    const slug = e.target.value
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
    document.getElementById('slug').value = slug;
});
```

### Editar Tienda

**Ruta:** `GET /admin/stores/{store}/edit`

**Vista:** `resources/views/admin/stores/edit.blade.php`

#### Funcionalidades
- ✅ Actualizar información básica
- ✅ Cambiar categoría de negocio
- ✅ Upload de nuevas imágenes
- ✅ Ver/cambiar plan actual
- ✅ Ver usuarios asociados
- ✅ Desvincular usuarios
- ✅ Toggle activo/inactivo
- ✅ Eliminar tienda

### Listar Tiendas

**Ruta:** `GET /admin/stores`

**Vista:** `resources/views/admin/stores/index.blade.php`

#### Funcionalidades
- ✅ Paginación (20 tiendas por página)
- ✅ Ver plan actual y estado
- ✅ Cambiar plan rápidamente
- ✅ Ver usuarios asociados
- ✅ Acciones rápidas (editar, toggle, eliminar)

---

## Flujos de Trabajo

### Flujo 1: Crear Usuario + Tienda

1. Admin accede a `/admin/users/create`
2. Completa datos del usuario
3. Marca checkbox "Crear tienda asociada"
4. Completa datos de la tienda
5. Selecciona plan
6. Submit → Transacción DB:
   - Crea usuario
   - Crea tienda
   - Vincula usuario a tienda (store_user)
   - Crea suscripción activa
   - Asigna imágenes por defecto según categoría
7. Redirect a `/admin/users` con mensaje de éxito

### Flujo 2: Cambiar Plan de Tienda

1. Admin accede a `/admin/stores/{store}/edit`
2. Click en "Cambiar Plan"
3. Selecciona nuevo plan
4. Submit → Transacción DB:
   - Cancela suscripciones activas (status = 'cancelled', ends_at = now())
   - Crea nueva suscripción (status = 'active', starts_at = now())
5. Redirect con mensaje de éxito

### Flujo 3: Vincular Usuario Existente a Tienda

**Opción A: Desde usuario**
1. Admin edita usuario en `/admin/users/{user}/edit`
2. Ve lista de tiendas asociadas
3. Puede desvincular con botón "Desvincular"

**Opción B: Desde tienda**
1. Admin edita tienda en `/admin/stores/{store}/edit`
2. Ve lista de usuarios asociados
3. Puede desvincular con botón "Desvincular"

---

## Validaciones

### Validaciones de Usuario

```php
// Crear
'name' => 'required|string|max:255'
'email' => 'required|string|email|max:255|unique:users'
'password' => 'nullable|string|min:8|confirmed'
'role' => 'required|in:admin,owner,seller'

// Actualizar
'email' => Rule::unique('users')->ignore($user->id)
```

### Validaciones de Tienda

```php
// Crear
'name' => 'required|string|max:255'
'slug' => [
    'required',
    'string',
    'max:50',
    'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
    Rule::unique('stores')->whereNull('deleted_at')
]
'ruc' => [
    'required',
    'string',
    'size:11',
    'regex:/^[0-9]{11}$/',
    Rule::unique('stores')->whereNull('deleted_at')
]
'business_category' => 'required|string|max:100'
'plan_id' => 'required|exists:plans,id'

// Actualizar
'slug' => Rule::unique('stores')->ignore($store->id)->whereNull('deleted_at')
'ruc' => Rule::unique('stores')->ignore($store->id)->whereNull('deleted_at')

// Imágenes
'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120'
```

### Protecciones Especiales

**No eliminar último admin:**
```php
if ($user->role === 'admin') {
    $adminCount = User::where('role', 'admin')->count();
    if ($adminCount <= 1) {
        return back()->withErrors(['error' => 'No puedes eliminar el último administrador']);
    }
}
```

**Slug único considerando soft deletes:**
```php
Rule::unique('stores')->whereNull('deleted_at')
```

---

## Sistema de Imágenes por Defecto

### Estructura de Directorios

```
storage/app/public/defaults/
├── restaurante/
│   ├── logo.png
│   └── hero.jpg
├── tienda/
│   ├── logo.png
│   └── hero.jpg
├── farmacia/
│   ├── logo.png
│   └── hero.jpg
├── bodega/
│   ├── logo.png
│   └── hero.jpg
└── general/
    ├── logo.png
    └── hero.jpg
```

### Mapeo de Categorías

```php
private function assignDefaultImages(Store $store)
{
    $defaultImages = [
        'restaurante' => [
            'logo' => 'defaults/restaurante/logo.png',
            'hero' => 'defaults/restaurante/hero.jpg',
        ],
        'tienda' => [
            'logo' => 'defaults/tienda/logo.png',
            'hero' => 'defaults/tienda/hero.jpg',
        ],
        'farmacia' => [
            'logo' => 'defaults/farmacia/logo.png',
            'hero' => 'defaults/farmacia/hero.jpg',
        ],
        'bodega' => [
            'logo' => 'defaults/bodega/logo.png',
            'hero' => 'defaults/bodega/hero.jpg',
        ],
        'default' => [
            'logo' => 'defaults/general/logo.png',
            'hero' => 'defaults/general/hero.jpg',
        ],
    ];

    $category = strtolower($store->business_category);
    $images = $defaultImages[$category] ?? $defaultImages['default'];

    $updateData = [];
    if (!$store->logo_path) {
        $updateData['logo_path'] = $images['logo'];
    }
    if (!$store->hero_image_path) {
        $updateData['hero_image_path'] = $images['hero'];
    }

    if (!empty($updateData)) {
        $store->update($updateData);
    }
}
```

### Lógica de Asignación

1. Si el usuario sube logo/hero → Usa los cargados
2. Si no sube → Asigna según `business_category`
3. Si categoría no existe en mapeo → Usa imágenes "general"

---

## Rutas API

### Rutas de Usuarios

```php
GET    /admin/users              → index()      Lista paginada
GET    /admin/users/create       → create()     Formulario crear
POST   /admin/users              → store()      Guardar nuevo
GET    /admin/users/{user}       → show()       Ver detalles
GET    /admin/users/{user}/edit  → edit()       Formulario editar
PUT    /admin/users/{user}       → update()     Actualizar
DELETE /admin/users/{user}       → destroy()    Eliminar (soft)
PATCH  /admin/users/{user}/toggle → toggle()    Toggle activo
POST   /admin/users/{user}/attach-store   → attachStore()
DELETE /admin/users/{user}/stores/{store} → detachStore()
```

### Rutas de Tiendas

```php
GET    /admin/stores                  → index()       Lista paginada
GET    /admin/stores/create           → create()      Formulario crear
POST   /admin/stores                  → store()       Guardar nueva
GET    /admin/stores/{store}          → show()        Ver detalles
GET    /admin/stores/{store}/edit     → edit()        Formulario editar
PUT    /admin/stores/{store}          → update()      Actualizar
DELETE /admin/stores/{store}          → destroy()     Eliminar (soft)
PATCH  /admin/stores/{store}/toggle   → toggle()      Toggle activo
PUT    /admin/stores/{store}/plan     → updatePlan()  Cambiar plan
POST   /admin/stores/{store}/attach-user     → attachUser()
DELETE /admin/stores/{store}/users/{user}    → detachUser()
```

---

## Testing

### Tests Recomendados

#### AdminUsersControllerTest

```php
// test_can_list_users()
// test_can_create_user()
// test_can_create_user_with_store()
// test_validates_email_uniqueness()
// test_can_update_user()
// test_can_delete_user()
// test_cannot_delete_last_admin()
// test_can_toggle_user_status()
// test_can_attach_store_to_user()
// test_can_detach_store_from_user()
```

#### AdminStoreControllerTest

```php
// test_can_list_stores()
// test_can_create_store()
// test_validates_slug_uniqueness()
// test_validates_ruc_format()
// test_assigns_default_images_by_category()
// test_can_update_store()
// test_can_upload_logo_and_hero()
// test_can_delete_store()
// test_can_toggle_store_status()
// test_can_update_plan()
// test_can_attach_user_to_store()
// test_can_detach_user_from_store()
```

### Comandos de Testing

```bash
# Todos los tests
php artisan test

# Tests específicos del admin
php artisan test --filter=Admin

# Tests con cobertura
php artisan test --coverage
```

---

## Mensajes de Éxito/Error

### Mensajes Implementados

**Éxito:**
- "Usuario creado exitosamente"
- "Usuario creado exitosamente con su tienda asociada"
- "Usuario actualizado exitosamente"
- "Usuario eliminado exitosamente"
- "Estado del usuario actualizado"
- "Tienda creada exitosamente"
- "Tienda actualizada exitosamente"
- "Tienda eliminada exitosamente"
- "Plan actualizado correctamente"

**Errores:**
- "Error al crear el usuario: {mensaje}"
- "Error al actualizar el usuario: {mensaje}"
- "Error al eliminar el usuario: {mensaje}"
- "No puedes eliminar el último administrador del sistema"
- "Error al crear la tienda: {mensaje}"
- "Error al actualizar la tienda: {mensaje}"
- "El usuario ya está asociado a esta tienda"

---

## Mejores Prácticas Implementadas

1. ✅ **Transacciones DB** para operaciones complejas
2. ✅ **Soft Deletes** para recuperación de datos
3. ✅ **Validación robusta** en formularios y backend
4. ✅ **Mensajes claros** de éxito/error
5. ✅ **Confirmaciones** antes de eliminar
6. ✅ **Auto-generación** de slugs
7. ✅ **Preview** de URLs en formularios
8. ✅ **Lazy loading** de relaciones
9. ✅ **Paginación** para performance
10. ✅ **Upload seguro** de imágenes con validación

---

## Próximos Pasos Sugeridos

- [ ] Agregar búsqueda avanzada con filtros combinados
- [ ] Implementar exportación de datos (CSV, Excel)
- [ ] Agregar logs de auditoría para cambios críticos
- [ ] Implementar bulk actions (eliminar múltiples, cambiar estado múltiple)
- [ ] Agregar estadísticas y gráficos en el dashboard
- [ ] Implementar sistema de notificaciones para admins
- [ ] Agregar API REST para integraciones externas
- [ ] Implementar cache para consultas frecuentes
- [ ] Agregar soporte para múltiples idiomas

---

## Soporte

Para más información o reportar bugs, contacta al equipo de desarrollo.

**Última actualización:** Enero 2025
**Versión:** 1.0.0