# Sistema Multi-Tenant por Dominio

## 🎯 Arquitectura Implementada

Este sistema utiliza **subdominios** como fuente de verdad para identificar tiendas (tenants).

### Flujo de Resolución

```
Usuario accede → Middleware detecta subdominio → Busca tienda → Registra en container
```

---

## 🔑 Componentes Principales

### 1. Middleware: `ResolveStoreByDomain`

**Ubicación:** `app/Http/Middleware/ResolveStoreByDomain.php`

**Responsabilidad:** Resolver la tienda actual basándose en el subdominio de la petición.

**Lógica:**

1. Obtiene el host actual: `mi-negocio-demo.minegocio.pe`
2. Extrae el subdominio (slug): `mi-negocio-demo`
3. Busca en BD con condiciones:
   - `slug` = `mi-negocio-demo`
   - `is_active` = `true`
   - `deleted_at` IS NULL
4. Si no existe o no cumple → `404`
5. Si existe → Registra en container: `app()->instance('currentStore', $store)`

**Reglas:**
- ✅ Dominio principal sin subdominio → Continúa (landing, admin)
- ✅ Subdominio válido + tienda activa → Resuelve tienda
- ❌ Subdominio válido + tienda inactiva → 404
- ❌ Subdominio inválido → 404

---

### 2. Ruta de Alias Humano

**Ubicación:** `routes/web.php` (línea ~21-35)

**Funcionalidad:** Redirigir de formato humano a subdominio técnico.

```php
GET minegocio.pe/{slug}  →  Redirect a https://{slug}.minegocio.pe
```

**Ejemplo:**
```
Usuario visita: minegocio.pe/juanita
Sistema redirige: https://juanita.minegocio.pe
```

**Características:**
- Sin lógica de negocio
- Sin consultas a BD
- Solo redirect HTTP 302
- Regex: `[a-z0-9-]+`

---

### 3. Helpers Globales

**Ubicación:** `app/helpers.php`

**Autoload:** Registrado en `composer.json` → `autoload.files`

#### `currentStore()`

Obtiene la tienda actual resuelta por el middleware.

```php
$store = currentStore();
echo $store->name; // "Mi Negocio Demo"
```

#### `hasCurrentStore()`

Verifica si hay una tienda en el contexto actual.

```php
if (hasCurrentStore()) {
    // Estamos en un subdominio de tienda
}
```

---

## 🔒 Bloqueo de Tiendas Inactivas

### Regla de Oro
**Tienda apagada = Tienda inexistente**

### Condiciones de Bloqueo

Una tienda es bloqueada (404) si:
- `is_active` = `false`
- `deleted_at` IS NOT NULL (soft delete)

### Implementación

El middleware `ResolveStoreByDomain` valida automáticamente:

```php
Store::where('slug', $slug)
    ->where('is_active', true)
    ->whereNull('deleted_at')
    ->first();
```

Si falla cualquier condición → `abort(404)`

---

## 🧪 Prueba de Funcionamiento

### Escenario: Tienda Activa

**Base de datos:**
```sql
slug: mi-negocio-demo
is_active: true
deleted_at: NULL
```

**Acceso:**
```
https://mi-negocio-demo.minegocio.pe
```

**Resultado esperado:**
```php
currentStore()->name === "Mi Negocio Demo"
currentStore()->slug === "mi-negocio-demo"
hasCurrentStore() === true
```

**Comportamiento del sistema:**
- ✅ Catálogo muestra productos de esta tienda
- ✅ Pedidos se asocian a esta tienda
- ✅ Checkout funciona con esta tienda
- ✅ Tickets generados para esta tienda

---

### Escenario: Tienda Inactiva

**Base de datos:**
```sql
slug: tienda-cerrada
is_active: false
deleted_at: NULL
```

**Acceso:**
```
https://tienda-cerrada.minegocio.pe
```

**Resultado esperado:**
```
HTTP 404 - Tienda no encontrada o inactiva
```

---

### Escenario: Tienda Eliminada

**Base de datos:**
```sql
slug: tienda-borrada
is_active: true
deleted_at: 2024-01-15 10:30:00
```

**Acceso:**
```
https://tienda-borrada.minegocio.pe
```

**Resultado esperado:**
```
HTTP 404 - Tienda no encontrada o inactiva
```

---

## 🌐 Configuración de Dominios

### Desarrollo Local

**Configuración:** `.env`
```env
APP_URL=http://localhost:8000
```

**Acceso:**
```
http://mi-negocio-demo.localhost:8000
```

**Nota:** Requiere configuración de DNS local o archivo `hosts`

---

### Producción

**Configuración:** `.env`
```env
APP_URL=https://minegocio.pe
```

**Acceso:**
```
https://mi-negocio-demo.minegocio.pe
```

**Requisitos:**
- Wildcard DNS: `*.minegocio.pe` → IP del servidor
- Certificado SSL wildcard (recomendado)

---

## 📊 Diagrama de Flujo

```
┌─────────────────────────────────────────┐
│  Usuario accede a URL                   │
└────────────┬────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────┐
│  ¿Es dominio principal?                 │
│  (minegocio.pe)                         │
└────┬────────────────────────────┬───────┘
     │ SÍ                         │ NO
     ▼                            ▼
┌─────────────┐      ┌────────────────────────┐
│  Continuar  │      │  Extraer subdominio    │
│  sin tienda │      │  (slug)                │
└─────────────┘      └───────────┬────────────┘
                                 │
                                 ▼
                     ┌────────────────────────┐
                     │  Buscar tienda en BD   │
                     │  - slug coincide       │
                     │  - is_active = true    │
                     │  - deleted_at IS NULL  │
                     └───────────┬────────────┘
                                 │
                    ┌────────────┴────────────┐
                    │                         │
                    ▼                         ▼
         ┌──────────────────┐      ┌──────────────────┐
         │  Tienda existe   │      │  No existe       │
         │  y activa        │      │  o inactiva      │
         └────────┬─────────┘      └────────┬─────────┘
                  │                         │
                  ▼                         ▼
      ┌──────────────────────┐    ┌──────────────────┐
      │  Registrar en        │    │  abort(404)      │
      │  container           │    │                  │
      │  app('currentStore') │    └──────────────────┘
      └──────────┬───────────┘
                 │
                 ▼
      ┌──────────────────────┐
      │  Continuar request   │
      │  con contexto tienda │
      └──────────────────────┘
```

---

## 🛡️ Seguridad

### Aislamiento de Datos

Cada tienda está completamente aislada:
- Los productos se filtran por `store_id`
- Los pedidos se filtran por `store_id`
- Las categorías se filtran por `store_id`

### Scopes Automáticos

Los modelos usan el trait `BelongsToStore` que aplica:
```php
protected static function booted()
{
    static::addGlobalScope(new StoreScope);
}
```

### Prevención de Acceso Cruzado

El middleware `EnforceStoreScope` valida que usuarios autenticados solo accedan a su tienda:
```php
if ($user->store_id !== currentStore()->id) {
    abort(403);
}
```

---

## 🚀 Uso en Controladores

### Acceso a la Tienda Actual

```php
use App\Models\Store;

class ProductController extends Controller
{
    public function index()
    {
        // Opción 1: Helper global
        $store = currentStore();
        
        // Opción 2: Service container
        $store = app('currentStore');
        
        // Los productos ya están filtrados por StoreScope
        $products = Product::all(); // Solo de esta tienda
        
        return view('products.index', compact('products', 'store'));
    }
}
```

### Crear Recursos Asociados

```php
public function store(Request $request)
{
    $product = Product::create([
        'name' => $request->name,
        'store_id' => currentStore()->id, // Asociación automática
        // ...
    ]);
    
    return redirect()->route('products.index');
}
```

---

## 📝 Notas Importantes

### ✅ Lo que SÍ hace el middleware

- Resuelve la tienda actual
- Valida estado activo
- Bloquea tiendas inactivas/eliminadas
- Registra en container para uso global

### ❌ Lo que NO hace el middleware

- Crear tiendas
- Redirigir URLs
- Lógica de frontend
- Modificar otros tenants
- Autenticación de usuarios

### 🎯 Principios de Diseño

1. **Single Responsibility:** El middleware solo resuelve la tienda
2. **Fail Fast:** Falla rápido si la tienda no existe
3. **Immutability:** No modifica estado global más allá del container
4. **Security First:** Bloquea acceso a tiendas inactivas sin exponer información

---

## 🔄 Flujo Completo del Sistema

```
1. Usuario → https://mi-negocio.minegocio.pe
2. Laravel recibe request
3. Middleware ResolveStoreByDomain se ejecuta
4. Extrae "mi-negocio" del subdominio
5. Busca tienda en BD (activa, no eliminada)
6. Registra en app('currentStore')
7. Request continúa al controlador
8. Controlador usa currentStore() para filtrar datos
9. Vista renderiza contenido de esa tienda específica
10. Usuario ve solo datos de su tienda
```

---

## 🧰 Comandos Útiles

### Ver tiendas activas
```bash
php artisan tinker
Store::where('is_active', true)->get(['id', 'slug', 'name']);
```

### Probar resolución de tienda
```bash
php artisan tinker
$store = Store::where('slug', 'mi-negocio-demo')->first();
app()->instance('currentStore', $store);
currentStore()->name;
```

### Regenerar autoload (después de modificar helpers)
```bash
composer dump-autoload
```

---

## 📚 Referencias

- Middleware: `app/Http/Middleware/ResolveStoreByDomain.php`
- Helpers: `app/helpers.php`
- Rutas: `routes/web.php`
- Modelo: `app/Models/Store.php`
- Configuración: `config/app.php` → `APP_URL`
