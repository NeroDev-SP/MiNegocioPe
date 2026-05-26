# Guía de Pruebas - Sistema Multi-Tenant por Dominio

## 🎯 Objetivo

Verificar que el sistema multi-tenant funciona correctamente con subdominios y bloqueo de tiendas inactivas.

---

## 📋 Pre-requisitos

### 1. Configurar DNS Local (Windows)

Editar el archivo `C:\Windows\System32\drivers\etc\hosts` como Administrador:

```
127.0.0.1    localhost
127.0.0.1    mi-negocio-demo.localhost
127.0.0.1    tienda-test.localhost
127.0.0.1    tienda-inactiva.localhost
```

### 2. Verificar Base de Datos

```bash
php artisan tinker
```

```php
// Crear tienda de prueba activa
$store1 = App\Models\Store::create([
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

// Crear tienda de prueba inactiva
$store2 = App\Models\Store::create([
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

// Crear tienda de prueba eliminada
$store3 = App\Models\Store::create([
    'name' => 'Tienda Eliminada',
    'slug' => 'tienda-eliminada',
    'is_active' => true,
    'email' => 'eliminada@minegocio.pe',
    'phone' => '999888777',
    'plan' => 'basic',
    'currency' => 'PEN',
    'country' => 'PE',
    'timezone' => 'America/Lima',
]);
$store3->delete(); // Soft delete
```

### 3. Iniciar Servidor

```bash
php artisan serve
```

---

## ✅ Casos de Prueba

### CASO 1: Acceso al Dominio Principal

**URL:** `http://localhost:8000`

**Resultado Esperado:**
- ✅ Página de inicio (landing) se carga correctamente
- ✅ No se resuelve ninguna tienda
- ✅ `hasCurrentStore()` devuelve `false`

**Verificar en el navegador:**
- Ver código fuente o consola del navegador
- No debe haber errores 404 o 500

---

### CASO 2: Acceso a Tienda Activa por Subdominio

**URL:** `http://mi-negocio-demo.localhost:8000`

**Resultado Esperado:**
- ✅ La página de la tienda se carga correctamente
- ✅ Se resuelve la tienda "Mi Negocio Demo"
- ✅ `currentStore()->name` = "Mi Negocio Demo"
- ✅ `currentStore()->slug` = "mi-negocio-demo"
- ✅ `hasCurrentStore()` devuelve `true`

**Verificar en el código:**

Agregar temporalmente en `StoreFrontController@index`:

```php
public function index()
{
    dd([
        'store_name' => currentStore()->name,
        'store_slug' => currentStore()->slug,
        'is_active' => currentStore()->is_active,
        'has_store' => hasCurrentStore(),
    ]);
}
```

---

### CASO 3: Acceso a Tienda Inactiva

**URL:** `http://tienda-inactiva.localhost:8000`

**Resultado Esperado:**
- ❌ Error 404
- ❌ Mensaje: "Tienda no encontrada o inactiva"
- ❌ No se expone información de la tienda

**Verificar:**
- No debe permitir el acceso
- No debe mostrar ningún dato de la tienda

---

### CASO 4: Acceso a Tienda Eliminada (Soft Delete)

**URL:** `http://tienda-eliminada.localhost:8000`

**Resultado Esperado:**
- ❌ Error 404
- ❌ Mensaje: "Tienda no encontrada o inactiva"
- ❌ No se expone información de la tienda

**Verificar:**
- No debe permitir el acceso
- Funciona igual que tienda inactiva

---

### CASO 5: Acceso a Tienda Inexistente

**URL:** `http://no-existe.localhost:8000`

**Resultado Esperado:**
- ❌ Error 404
- ❌ Mensaje: "Tienda no encontrada o inactiva"

**Verificar:**
- No debe intentar crear la tienda
- No debe mostrar error de base de datos

---

### CASO 6: Alias Humano (Redirección)

**URL:** `http://localhost:8000/mi-negocio-demo`

**Resultado Esperado:**
- ✅ Redirección HTTP 302
- ✅ Destino: `http://mi-negocio-demo.localhost:8000`
- ✅ El navegador cambia la URL automáticamente

**Verificar con curl:**

```bash
curl -I http://localhost:8000/mi-negocio-demo
```

Debe mostrar:
```
HTTP/1.1 302 Found
Location: http://mi-negocio-demo.localhost:8000
```

---

### CASO 7: Productos Filtrados por Tienda

**Setup:**

```bash
php artisan tinker
```

```php
$store1 = App\Models\Store::where('slug', 'mi-negocio-demo')->first();
$store2 = App\Models\Store::create([
    'name' => 'Otra Tienda',
    'slug' => 'otra-tienda',
    'is_active' => true,
    'email' => 'otra@minegocio.pe',
    'phone' => '999888777',
    'plan' => 'basic',
    'currency' => 'PEN',
    'country' => 'PE',
    'timezone' => 'America/Lima',
]);

// Crear productos para tienda 1
App\Models\Product::create([
    'store_id' => $store1->id,
    'name' => 'Producto de Demo',
    'slug' => 'producto-demo',
    'price' => 100,
    'stock' => 10,
]);

// Crear productos para tienda 2
App\Models\Product::create([
    'store_id' => $store2->id,
    'name' => 'Producto de Otra Tienda',
    'slug' => 'producto-otra',
    'price' => 200,
    'stock' => 5,
]);
```

**Prueba:**

1. Acceder a `http://mi-negocio-demo.localhost:8000`
2. Verificar que SOLO se muestran productos de "Mi Negocio Demo"
3. No deben aparecer productos de "Otra Tienda"

**Resultado Esperado:**
- ✅ Solo 1 producto visible: "Producto de Demo"
- ✅ No se muestra "Producto de Otra Tienda"

---

## 🔍 Verificaciones en Código

### Helper currentStore()

Agregar en cualquier controlador de tienda:

```php
public function index()
{
    $store = currentStore();
    
    logger()->info('Store resolved', [
        'id' => $store->id,
        'name' => $store->name,
        'slug' => $store->slug,
        'is_active' => $store->is_active,
    ]);
    
    // ... resto del código
}
```

Revisar logs en `storage/logs/laravel.log`

---

### Helper hasCurrentStore()

```php
if (hasCurrentStore()) {
    echo "Estamos en contexto de tienda: " . currentStore()->name;
} else {
    echo "No hay tienda en contexto (dominio principal)";
}
```

---

## 🧪 Tests Automatizados (Opcional)

Crear test en `tests/Feature/MultiTenantTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiTenantTest extends TestCase
{
    use RefreshDatabase;

    public function test_main_domain_does_not_resolve_store()
    {
        $response = $this->get('http://localhost:8000');
        $response->assertStatus(200);
        $this->assertFalse(hasCurrentStore());
    }

    public function test_active_store_resolves_correctly()
    {
        $store = Store::factory()->create([
            'slug' => 'test-store',
            'is_active' => true,
        ]);

        $response = $this->get('http://test-store.localhost:8000');
        $response->assertStatus(200);
        $this->assertTrue(hasCurrentStore());
        $this->assertEquals($store->id, currentStore()->id);
    }

    public function test_inactive_store_returns_404()
    {
        Store::factory()->create([
            'slug' => 'inactive-store',
            'is_active' => false,
        ]);

        $response = $this->get('http://inactive-store.localhost:8000');
        $response->assertStatus(404);
    }

    public function test_deleted_store_returns_404()
    {
        $store = Store::factory()->create([
            'slug' => 'deleted-store',
            'is_active' => true,
        ]);
        $store->delete();

        $response = $this->get('http://deleted-store.localhost:8000');
        $response->assertStatus(404);
    }

    public function test_nonexistent_store_returns_404()
    {
        $response = $this->get('http://nonexistent.localhost:8000');
        $response->assertStatus(404);
    }

    public function test_human_alias_redirects_to_subdomain()
    {
        Store::factory()->create([
            'slug' => 'my-store',
            'is_active' => true,
        ]);

        $response = $this->get('http://localhost:8000/my-store');
        $response->assertRedirect('http://my-store.localhost:8000');
    }
}
```

Ejecutar:

```bash
php artisan test --filter MultiTenantTest
```

---

## 🐛 Troubleshooting

### Problema: "Tienda no encontrada" en tienda activa

**Solución:**

1. Verificar que la tienda existe en BD:
```bash
php artisan tinker
App\Models\Store::where('slug', 'mi-negocio-demo')->first();
```

2. Verificar que `is_active = true`:
```bash
App\Models\Store::where('slug', 'mi-negocio-demo')->update(['is_active' => true]);
```

3. Verificar que no está eliminada:
```bash
App\Models\Store::withTrashed()->where('slug', 'mi-negocio-demo')->restore();
```

---

### Problema: Subdominio no funciona localmente

**Solución:**

1. Agregar entrada en hosts:
```
127.0.0.1    mi-negocio-demo.localhost
```

2. Limpiar caché DNS:
```bash
ipconfig /flushdns
```

3. Reiniciar navegador

---

### Problema: Redirección no funciona

**Solución:**

1. Verificar que `APP_URL` está configurado correctamente en `.env`:
```env
APP_URL=http://localhost:8000
```

2. Limpiar caché de rutas:
```bash
php artisan route:clear
php artisan config:clear
```

---

## ✔️ Checklist de Validación

- [ ] Dominio principal carga sin resolver tienda
- [ ] Tienda activa se resuelve correctamente por subdominio
- [ ] Tienda inactiva retorna 404
- [ ] Tienda eliminada retorna 404
- [ ] Tienda inexistente retorna 404
- [ ] Alias `/slug` redirige a subdominio
- [ ] Helper `currentStore()` funciona
- [ ] Helper `hasCurrentStore()` funciona
- [ ] Productos se filtran por tienda
- [ ] Pedidos se asocian a la tienda correcta
- [ ] No hay acceso cruzado entre tiendas

---

## 📊 Resultados Esperados

| Caso | URL | Status | Tienda Resuelta |
|------|-----|--------|-----------------|
| Dominio principal | localhost:8000 | 200 | No |
| Tienda activa | mi-negocio-demo.localhost:8000 | 200 | Sí |
| Tienda inactiva | tienda-inactiva.localhost:8000 | 404 | No |
| Tienda eliminada | tienda-eliminada.localhost:8000 | 404 | No |
| Tienda inexistente | no-existe.localhost:8000 | 404 | No |
| Alias | localhost:8000/mi-negocio-demo | 302 → 200 | Sí (después de redirect) |

---

## 🎓 Conclusión

Si todos los casos de prueba pasan:

✅ **Sistema Multi-Tenant FUNCIONANDO CORRECTAMENTE**

El sistema ahora:
- Resuelve tiendas por subdominio
- Bloquea tiendas inactivas/eliminadas
- Proporciona helpers globales
- Aísla datos por tienda
- Soporta alias humanos