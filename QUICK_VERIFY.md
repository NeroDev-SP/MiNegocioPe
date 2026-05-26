# ⚡ Verificación Rápida del Sistema Multi-Tenant

## 🔍 Verificar que todo está instalado

```bash
# 1. Verificar autoload de helpers
composer dump-autoload

# 2. Verificar sintaxis de archivos clave
php -l app/Http/Middleware/ResolveStoreByDomain.php
php -l app/helpers.php
php -l routes/web.php
```

---

## 🗄️ Crear Tiendas de Prueba

```bash
php artisan tinker
```

```php
// Tienda ACTIVA
App\Models\Store::create([
    'name' => 'Mi Negocio Demo',
    'slug' => 'mi-negocio-demo',
    'is_active' => true,
    'email' => 'demo@minegocio.pe',
    'phone' => '999888777',
    'plan' => 'basic',
    'currency' => 'PEN',
    'country' => 'PE',
    'timezone' => 'America/Lima',
]);

// Tienda INACTIVA
App\Models\Store::create([
    'name' => 'Tienda Inactiva',
    'slug' => 'tienda-inactiva',
    'is_active' => false,
    'email' => 'inactiva@minegocio.pe',
    'phone' => '999888777',
    'plan' => 'basic',
    'currency' => 'PEN',
    'country' => 'PE',
    'timezone' => 'America/Lima',
]);

// Verificar creación
App\Models\Store::all(['id', 'slug', 'is_active', 'deleted_at']);
```

---

## 🌐 Configurar DNS Local (Windows)

**Archivo:** `C:\Windows\System32\drivers\etc\hosts`

**Agregar estas líneas:**
```
127.0.0.1    localhost
127.0.0.1    mi-negocio-demo.localhost
127.0.0.1    tienda-inactiva.localhost
```

**Nota:** Requiere permisos de Administrador

---

## 🚀 Iniciar Servidor

```bash
php artisan serve
```

---

## ✅ Pruebas Rápidas en Navegador

### 1. Dominio Principal (sin tienda)
```
URL: http://localhost:8000
Esperado: ✅ Landing page carga normalmente
```

### 2. Tienda Activa
```
URL: http://mi-negocio-demo.localhost:8000
Esperado: ✅ Página de tienda se carga
```

### 3. Tienda Inactiva
```
URL: http://tienda-inactiva.localhost:8000
Esperado: ❌ Error 404 - "Tienda no encontrada o inactiva"
```

### 4. Alias Humano (Redirección)
```
URL: http://localhost:8000/mi-negocio-demo
Esperado: ↪️ Redirige a http://mi-negocio-demo.localhost:8000
```

---

## 🧪 Probar Helpers en Código

**Temporal:** Agregar en `app/Http/Controllers/StoreFrontController.php` método `index()`:

```php
public function index()
{
    // Probar helpers
    if (hasCurrentStore()) {
        dd([
            'helper_works' => true,
            'store_name' => currentStore()->name,
            'store_slug' => currentStore()->slug,
            'is_active' => currentStore()->is_active,
            'store_id' => currentStore()->id,
        ]);
    }
    
    // Resto del código original...
}
```

**Acceder a:** `http://mi-negocio-demo.localhost:8000`

**Resultado esperado:**
```php
[
    "helper_works" => true,
    "store_name" => "Mi Negocio Demo",
    "store_slug" => "mi-negocio-demo",
    "is_active" => true,
    "store_id" => 1,
]
```

---

## 🔍 Verificar en Base de Datos

```bash
php artisan tinker
```

```php
// Ver todas las tiendas
App\Models\Store::all(['id', 'slug', 'name', 'is_active']);

// Ver tienda específica
App\Models\Store::where('slug', 'mi-negocio-demo')->first();

// Activar tienda
App\Models\Store::where('slug', 'mi-negocio-demo')->update(['is_active' => true]);

// Desactivar tienda
App\Models\Store::where('slug', 'mi-negocio-demo')->update(['is_active' => false]);

// Ver tiendas eliminadas
App\Models\Store::onlyTrashed()->get(['id', 'slug', 'deleted_at']);

// Restaurar tienda eliminada
App\Models\Store::withTrashed()->where('slug', 'mi-negocio-demo')->restore();
```

---

## 🧹 Limpiar Cachés

```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
composer dump-autoload
```

---

## 📊 Ver Rutas Registradas

```bash
# Ver todas las rutas
php artisan route:list

# Filtrar rutas de tienda
php artisan route:list | grep store

# Ver solo nombres de rutas
php artisan route:list | grep "store\."
```

---

## 🐛 Troubleshooting Rápido

### Error: "Tienda no encontrada" en tienda que debería funcionar

```bash
php artisan tinker
```

```php
// Verificar tienda
$store = App\Models\Store::where('slug', 'mi-negocio-demo')->first();

// Ver estado completo
$store->only(['id', 'slug', 'is_active', 'deleted_at']);

// Activar si está inactiva
$store->update(['is_active' => true]);

// Restaurar si está eliminada
if ($store->trashed()) {
    $store->restore();
}
```

### Error: Helpers no reconocidos

```bash
# Regenerar autoload
composer dump-autoload

# Verificar que está registrado
composer show --autoload | grep helpers

# Reiniciar servidor
# Ctrl+C y luego:
php artisan serve
```

### Error: Subdominio no funciona localmente

1. Verificar archivo hosts
2. Limpiar DNS: `ipconfig /flushdns`
3. Reiniciar navegador
4. Verificar `APP_URL` en `.env`

---

## ✨ Test de Integración Completo

```bash
php artisan tinker
```

```php
// 1. Crear tienda
$store = App\Models\Store::create([
    'name' => 'Test Store',
    'slug' => 'test-store',
    'is_active' => true,
    'email' => 'test@minegocio.pe',
    'phone' => '999888777',
    'plan' => 'basic',
    'currency' => 'PEN',
    'country' => 'PE',
    'timezone' => 'America/Lima',
]);

// 2. Crear categoría para esta tienda
$category = App\Models\Category::create([
    'store_id' => $store->id,
    'name' => 'Categoría Test',
    'slug' => 'categoria-test',
]);

// 3. Crear producto para esta tienda
$product = App\Models\Product::create([
    'store_id' => $store->id,
    'category_id' => $category->id,
    'name' => 'Producto Test',
    'slug' => 'producto-test',
    'price' => 100,
    'stock' => 10,
]);

// 4. Simular resolución de tienda
app()->instance('currentStore', $store);

// 5. Verificar que helper funciona
currentStore()->name; // Debe retornar "Test Store"
hasCurrentStore(); // Debe retornar true

// 6. Verificar filtrado (solo productos de esta tienda)
App\Models\Product::count(); // Debe contar solo productos de test-store
```

**Acceder a:** `http://test-store.localhost:8000`

**Debe mostrar solo el producto "Producto Test"**

---

## 🎯 Checklist Final

- [ ] `composer dump-autoload` ejecutado sin errores
- [ ] Archivos de sintaxis verificados (sin errores)
- [ ] Tiendas de prueba creadas en BD
- [ ] Archivo `hosts` configurado
- [ ] Servidor iniciado con `php artisan serve`
- [ ] Dominio principal carga correctamente
- [ ] Tienda activa carga correctamente
- [ ] Tienda inactiva retorna 404
- [ ] Alias redirige correctamente
- [ ] Helper `currentStore()` funciona
- [ ] Helper `hasCurrentStore()` funciona
- [ ] Productos se filtran por tienda

---

## 🎉 Si todos los checks pasan:

**✅ SISTEMA MULTI-TENANT FUNCIONANDO CORRECTAMENTE**

El sistema está listo para:
- Desarrollo de features adicionales
- Testing de integración
- Despliegue en staging/producción