# 🏪 MiNegocio.pe - Plataforma SaaS Multi-Tenant

Sistema de comercio electrónico multi-tenant que permite a emprendedores crear y gestionar sus tiendas online con subdominios personalizados.

---

## 🎯 Características Principales

### ✅ Multi-Tenant por Subdominios
- Cada tienda tiene su propio subdominio: `mi-negocio.minegocio.pe`
- Aislamiento completo de datos entre tiendas
- Bloqueo automático de tiendas inactivas o eliminadas
- Alias humano amigable: `minegocio.pe/mi-negocio`

### 📦 Gestión de Tiendas
- Panel de administración para propietarios
- Catálogo de productos con categorías
- Gestión de pedidos y pagos
- Personalización de configuración (nombre, logo, contacto)
- Sistema de tickets/comprobantes

### 🔐 Roles y Permisos
- **Admin:** Gestión global de tiendas y usuarios
- **Owner:** Gestión de su propia tienda
- Middleware de protección por rol

### 📊 Panel de Control
- Dashboard con métricas en tiempo real
- Gestión de productos y categorías
- Seguimiento de pedidos
- Comprobantes de pago
- Facturación y suscripciones

---

## 🏗️ Arquitectura Multi-Tenant

### Flujo de Resolución de Tienda

```
Usuario → https://mi-tienda.minegocio.pe
    ↓
Middleware: ResolveStoreByDomain
    ↓
Extrae subdominio: "mi-tienda"
    ↓
Busca en BD: slug='mi-tienda', is_active=true, deleted_at=NULL
    ↓
Si existe → app()->instance('currentStore', $store)
    ↓
Controladores usan: currentStore()
```

### Componentes Clave

| Componente | Ubicación | Propósito |
|------------|-----------|-----------|
| Middleware | `app/Http/Middleware/ResolveStoreByDomain.php` | Resuelve tienda por subdominio |
| Helpers | `app/helpers.php` | `currentStore()`, `hasCurrentStore()` |
| Modelo | `app/Models/Store.php` | Entidad de tienda con soft deletes |
| Rutas | `routes/web.php` | Configuración de dominios y subdominios |

---

## 🚀 Instalación

### Pre-requisitos
- PHP 8.2+
- Composer
- Node.js 18+
- MySQL/PostgreSQL
- Laravel 11

### Pasos de Instalación

```bash
# 1. Clonar repositorio
git clone https://github.com/tu-usuario/minegocio-pe.git
cd minegocio-pe

# 2. Instalar dependencias PHP
composer install

# 3. Instalar dependencias Node
npm install

# 4. Configurar entorno
cp .env.example .env
php artisan key:generate

# 5. Configurar base de datos en .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=minegocio
DB_USERNAME=root
DB_PASSWORD=

# 6. Ejecutar migraciones
php artisan migrate

# 7. Seed de datos iniciales (opcional)
php artisan db:seed

# 8. Compilar assets
npm run build

# 9. Iniciar servidor
php artisan serve
```

---

## 🌐 Configuración de Subdominios

### Desarrollo Local (Windows)

Editar `C:\Windows\System32\drivers\etc\hosts`:

```
127.0.0.1    localhost
127.0.0.1    mi-tienda.localhost
127.0.0.1    otra-tienda.localhost
```

### Configuración `.env`

```env
APP_URL=http://localhost:8000
```

### Producción

Configurar DNS wildcard:

```
*.minegocio.pe  →  IP_DEL_SERVIDOR
```

Configuración `.env`:

```env
APP_URL=https://minegocio.pe
```

**Nota:** Se recomienda certificado SSL wildcard para subdominios.

---

## 📚 Uso del Sistema

### Helpers Globales

```php
// Obtener tienda actual
$store = currentStore();
echo $store->name; // "Mi Negocio"

// Verificar si hay tienda en contexto
if (hasCurrentStore()) {
    // Código para subdominios de tienda
} else {
    // Código para dominio principal
}
```

### En Controladores

```php
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        // Los productos ya están filtrados por tienda automáticamente
        $products = Product::all();
        $store = currentStore();
        
        return view('products.index', compact('products', 'store'));
    }
}
```

### En Vistas Blade

```blade
@if(hasCurrentStore())
    <h1>{{ currentStore()->name }}</h1>
    <p>Teléfono: {{ currentStore()->phone }}</p>
@endif
```

---

## 🧪 Testing

### Crear Tiendas de Prueba

```bash
php artisan tinker
```

```php
App\Models\Store::create([
    'name' => 'Mi Tienda Demo',
    'slug' => 'mi-tienda',
    'is_active' => true,
    'email' => 'demo@minegocio.pe',
    'phone' => '999888777',
    'plan' => 'basic',
    'currency' => 'PEN',
    'country' => 'PE',
    'timezone' => 'America/Lima',
]);
```

### Verificación Rápida

```bash
# Verificar rutas
php artisan route:list

# Limpiar cachés
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Regenerar autoload
composer dump-autoload
```

---

## 📖 Documentación Adicional

- **[MULTI_TENANT_DOMAINS.md](MULTI_TENANT_DOMAINS.md)** - Documentación técnica completa del sistema multi-tenant
- **[TESTING_GUIDE.md](TESTING_GUIDE.md)** - Guía detallada de pruebas y casos de uso
- **[QUICK_VERIFY.md](QUICK_VERIFY.md)** - Comandos rápidos de verificación
- **[IMPLEMENTACION_COMPLETADA.md](IMPLEMENTACION_COMPLETADA.md)** - Resumen de la implementación
- **[PROGRESS.md](PROGRESS.md)** - Progreso del desarrollo

---

## 🛡️ Seguridad

### Aislamiento de Datos
- ✅ Cada tienda solo accede a sus propios datos
- ✅ Global Scopes automáticos en modelos
- ✅ Middleware de validación de acceso
- ✅ Protección contra acceso cruzado

### Validaciones
- ✅ Tiendas inactivas son inaccesibles (404)
- ✅ Tiendas eliminadas son inaccesibles (404)
- ✅ Sin exposición de información sensible en errores

---

## 🗂️ Estructura del Proyecto

```
MiNegocioPe/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Controladores admin
│   │   │   ├── Panel/          # Controladores panel vendedor
│   │   │   └── StoreFront*     # Controladores tienda pública
│   │   └── Middleware/
│   │       ├── ResolveStoreByDomain.php  # ⭐ Clave multi-tenant
│   │       ├── EnforceStoreScope.php
│   │       └── RoleMiddleware.php
│   ├── Models/
│   │   ├── Store.php           # Modelo principal de tienda
│   │   ├── Product.php
│   │   ├── Order.php
│   │   └── ...
│   ├── helpers.php              # ⭐ currentStore(), hasCurrentStore()
│   └── ...
├── routes/
│   └── web.php                  # ⭐ Configuración de dominios
├── resources/
│   └── views/
│       ├── admin/              # Vistas admin
│       ├── panel/              # Vistas panel vendedor
│       └── store/              # Vistas tienda pública
├── database/
│   └── migrations/
└── ...
```

---

## 🔧 Tecnologías Utilizadas

- **Backend:** Laravel 11
- **Frontend:** Blade + Alpine.js + Tailwind CSS
- **Base de Datos:** MySQL
- **PDF:** DomPDF
- **Autenticación:** Laravel Breeze
- **Assets:** Vite

---

## 📊 Casos de Uso

### ✅ Funcionamiento Correcto

| Escenario | URL | Resultado |
|-----------|-----|-----------|
| Dominio principal | `minegocio.pe` | Landing page |
| Tienda activa | `mi-tienda.minegocio.pe` | Catálogo de tienda |
| Alias humano | `minegocio.pe/mi-tienda` | Redirect → subdominio |

### ❌ Bloqueos Automáticos

| Escenario | URL | Resultado |
|-----------|-----|-----------|
| Tienda inactiva | `inactiva.minegocio.pe` | HTTP 404 |
| Tienda eliminada | `borrada.minegocio.pe` | HTTP 404 |
| Slug no existe | `noexiste.minegocio.pe` | HTTP 404 |

---

## 🐛 Troubleshooting

### Problema: Subdominio no funciona

**Solución:**
1. Verificar archivo `hosts`
2. Ejecutar `ipconfig /flushdns`
3. Reiniciar navegador
4. Verificar `APP_URL` en `.env`

### Problema: Helper no reconocido

**Solución:**
```bash
composer dump-autoload
```

### Problema: Tienda activa muestra 404

**Solución:**
```bash
php artisan tinker
App\Models\Store::where('slug', 'mi-tienda')->update(['is_active' => true]);
```

---

## 🤝 Contribución

Este es un proyecto privado en desarrollo. Las contribuciones están limitadas al equipo de desarrollo.

---

## 📄 Licencia

Este proyecto es propietario y confidencial. Todos los derechos reservados.

---

## 👥 Equipo

Desarrollado por el equipo de MiNegocio.pe

---

## 📞 Soporte

Para soporte técnico, contactar a: soporte@minegocio.pe

---

## 🎯 Roadmap

- [x] Sistema multi-tenant por subdominios
- [x] Gestión de productos y categorías
- [x] Sistema de pedidos
- [x] Comprobantes PDF
- [x] Panel de administración
- [ ] Dominios personalizados (ej: mitienda.com)
- [ ] Pasarelas de pago (Mercado Pago, Stripe)
- [ ] SEO avanzado por tienda
- [ ] Analytics y reportes
- [ ] API REST
- [ ] Aplicación móvil

---

## 📈 Estado del Proyecto

**Versión:** 1.0.0 (Beta)  
**Estado:** ✅ Core Multi-Tenant Operativo  
**Última Actualización:** 2024

---

**Hecho con ❤️ en Perú 🇵🇪**