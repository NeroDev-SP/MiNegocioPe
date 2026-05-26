# 🔐 CREDENCIALES Y ACCESO - MiNegocio.pe

## ⚠️ PROBLEMA 504 GATEWAY TIMEOUT - SOLUCIÓN

El error **504 Gateway Timeout** en `localhost:8000` NO es un problema de base de datos.

### 🎯 Causa Real del 504

El 504 ocurre por problemas de **Nginx ↔ PHP-FPM**:

1. ❌ **Nginx sin wildcard** - No captura subdominios `*.minegocio.pe`
2. ❌ **Middleware sin abort()** - PHP-FPM espera eternamente
3. ❌ **Timeouts cortos** - Nginx corta la conexión muy rápido
4. ❌ **DNS local mal configurado** - Subdominios no resuelven

### ✅ Solución Implementada

1. ✅ **Nginx actualizado** con wildcard support (`*.localhost`, `*.minegocio.pe`)
2. ✅ **Middleware mejorado** con `abort()` explícito y logs
3. ✅ **Timeouts aumentados** a 300 segundos
4. ✅ **Documentación completa** en `DOCKER_SETUP.md`

---

## 🐳 USANDO DOCKER (Recomendado)

Si estás usando Docker (tienes `docker-compose.yml`), **lee primero `DOCKER_SETUP.md`**.

### Inicio Rápido Docker

```bash
# Opción 1: Script automático
bash docker-start.sh

# Opción 2: Manual
docker-compose down
docker-compose build --no-cache
docker-compose up -d
docker exec minegocio_php php artisan migrate --force
docker exec minegocio_php php artisan db:seed --force
```

**Credenciales (mismas que abajo)** ⬇️

---

## 💻 SIN DOCKER (Artisan Serve)

Si NO usas Docker y prefieres `php artisan serve`:

---

## 🚀 PASOS PARA INICIAR EL SISTEMA

### 1️⃣ Configurar Base de Datos

El proyecto usa **PostgreSQL**. Tienes dos opciones:

#### OPCIÓN A: Usar PostgreSQL (Recomendado)

**Instalar PostgreSQL:**
- Descargar: https://www.postgresql.org/download/windows/
- Durante instalación, configurar password para usuario `postgres`

**Configurar `.env`:**
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=minegocio
DB_USERNAME=postgres
DB_PASSWORD=tu_password_aqui
```

**Crear base de datos:**
```bash
# Abrir psql o pgAdmin
createdb minegocio
```

#### OPCIÓN B: Cambiar a MySQL

**Configurar `.env`:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=minegocio
DB_USERNAME=root
DB_PASSWORD=
```

**Crear base de datos:**
```bash
# En MySQL
CREATE DATABASE minegocio;
```

---

### 2️⃣ Ejecutar Migraciones y Seeders

```bash
# Limpiar configuración
php artisan config:clear

# Ejecutar migraciones
php artisan migrate

# Ejecutar seeders (crea usuarios y tiendas de prueba)
php artisan db:seed
```

---

### 3️⃣ Iniciar Servidor

```bash
php artisan serve
```

**Salida esperada:**
**Resultado esperado:**
```
INFO  Server running on [http://127.0.0.1:8000].

Press Ctrl+C to stop the server
```

**IMPORTANTE:** Si usas Docker, NO ejecutes `php artisan serve`. En su lugar:
```bash
docker-compose up -d
```

---

### 4️⃣ Configurar DNS Local (Windows)

**Editar como Administrador:** `C:\Windows\System32\drivers\etc\hosts`

**Agregar estas líneas:**
```
127.0.0.1    localhost
127.0.0.1    mi-negocio-demo.localhost
```

**Guardar y cerrar**

**Limpiar DNS:**
```cmd
ipconfig /flushdns
```

---

## 🔑 CREDENCIALES POR DEFECTO

### 👑 SUPER ADMIN (Plataforma)

**Acceso al Panel Admin:**
```
URL:      http://localhost:8000/admin/dashboard
Email:    admin@admin.com
Password: admin123
Rol:      admin
```

**Funciones:**
- Ver todas las tiendas
- Activar/desactivar tiendas
- Gestionar usuarios
- Cambiar planes
- Ver métricas globales

---

### 🏪 OWNER TIENDA DEMO

**Acceso al Panel de Tienda:**
```
URL:      http://localhost:8000/panel/dashboard
Email:    owner@minegocio.pe
Password: password
Rol:      owner
Tienda:   Mi Negocio Demo (slug: mi-negocio-demo)
```

**Funciones:**
- Gestionar productos
- Ver pedidos
- Configurar tienda
- Gestionar categorías
- Ver reportes de su tienda

---

### 🛍️ TIENDA PÚBLICA (Sin login)

**Ver Tienda Demo:**
```
URL Subdominio:  http://mi-negocio-demo.localhost:8000
URL Alias:       http://localhost:8000/mi-negocio-demo (redirige al subdominio)
```

**Funciones:**
- Ver catálogo de productos
- Agregar al carrito
- Hacer pedidos (sin necesidad de cuenta)
- Ver términos y condiciones

---

## 📍 MAPA DE URLS

### Dominio Principal: `localhost:8000`

| Ruta | Descripción | Auth | Rol |
|------|-------------|------|-----|
| `/` | Landing page | No | - |
| `/login` | Iniciar sesión | No | - |
| `/register` | Registrarse | No | - |
| `/admin/dashboard` | Panel admin | Sí | admin |
| `/admin/tiendas` | Gestión de tiendas | Sí | admin |
| `/admin/usuarios` | Gestión de usuarios | Sí | admin |
| `/panel/dashboard` | Panel vendedor | Sí | owner |
| `/panel/products` | Productos | Sí | owner |
| `/panel/orders` | Pedidos | Sí | owner |
| `/panel/settings` | Configuración | Sí | owner |
| `/{slug}` | Alias redirect | No | - |

### Subdominio Tienda: `mi-negocio-demo.localhost:8000`

| Ruta | Descripción | Auth |
|------|-------------|------|
| `/` | Catálogo tienda | No |
| `/cart` | Carrito | No |
| `/checkout` | Checkout | No |
| `/checkout/{order}/success` | Pedido exitoso | No |
| `/{product-slug}` | Detalle producto | No |
| `/terminos-y-condiciones` | Términos | No |
| `/libro-de-reclamaciones` | Reclamos | No |

---

## 🧪 VERIFICACIÓN RÁPIDA

### 1. ¿Base de datos funcionando?

```bash
php artisan tinker
```

```php
App\Models\Store::count();
// Debe retornar: 1 (o más)
```

Si da error, revisar configuración de BD en `.env`

### 2. ¿Usuarios creados?

```bash
php artisan tinker
```

```php
App\Models\User::all(['email', 'role']);
// Debe mostrar:
// admin@admin.com (admin)
// owner@minegocio.pe (owner)
```

### 3. ¿Servidor corriendo?

Abrir navegador: `http://localhost:8000`

**Debería mostrar:** Landing page (no 404, no 504)

### 4. ¿Tienda activa?

```bash
php artisan tinker
```

```php
App\Models\Store::where('slug', 'mi-negocio-demo')->first();
// Debe mostrar la tienda con is_active = true
```

---

## 🔧 COMANDOS ÚTILES

### Ver todos los usuarios
```bash
php artisan tinker
```
```php
App\Models\User::all(['id', 'name', 'email', 'role', 'store_id']);
```

### Ver todas las tiendas activas
```bash
php artisan tinker
```
```php
App\Models\Store::where('is_active', true)->get(['id', 'name', 'slug']);
```

### Crear nueva tienda
```bash
php artisan tinker
```
```php
$store = App\Models\Store::create([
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

// Agregar entrada en hosts:
// 127.0.0.1    otra-tienda.localhost

// Luego acceder: http://otra-tienda.localhost:8000
```

### Crear usuario owner para una tienda
```bash
php artisan tinker
```
```php
$store = App\Models\Store::where('slug', 'mi-negocio-demo')->first();

App\Models\User::create([
    'name' => 'Nuevo Vendedor',
    'email' => 'vendedor@minegocio.pe',
    'password' => bcrypt('password'),
    'role' => 'owner',
    'store_id' => $store->id,
]);
```

### Resetear password
```bash
php artisan tinker
```
```php
$user = App\Models\User::where('email', 'admin@admin.com')->first();
$user->password = bcrypt('nueva_password');
$user->save();
```

---

## 🐛 TROUBLESHOOTING

### Error: "504 Gateway Timeout"

**Causa REAL:** Problema Nginx ↔ PHP-FPM (NO es base de datos)

**Diagnóstico:**

```bash
# 1. Si usas Docker:
docker-compose logs nginx | tail -50
docker-compose logs php | tail -50

# Buscar:
# "upstream timed out" → Nginx no recibe respuesta de PHP
# "ResolveStoreByDomain" → Ver si middleware se ejecuta

# 2. Si usas php artisan serve:
# Verificar que el servidor esté corriendo
curl -I http://localhost:8000
```

**Solución Docker:**

```bash
# 1. Reiniciar contenedores
docker-compose restart

# 2. Verificar configuración Nginx
docker exec minegocio_nginx nginx -t

# 3. Ver logs en tiempo real
docker-compose logs -f

# 4. Si persiste, reconstruir
docker-compose down
docker-compose build --no-cache
docker-compose up -d
```

**Solución Artisan Serve:**

```bash
# 1. Limpiar config
php artisan config:clear

# 2. Reiniciar servidor
# Ctrl+C para detener
php artisan serve
```

**Verificar Middleware:**

```bash
# Ver logs del middleware
tail -f storage/logs/laravel.log | grep ResolveStoreByDomain

# Debe mostrar:
# "ResolveStoreByDomain: Tienda resuelta correctamente"
# Si muestra "Tienda no encontrada" → La tienda no existe en BD
```

---

### Error: "could not find driver (pgsql)"
**Causa:** PHP no tiene extensión PostgreSQL habilitada

**Solución:**

**Opción 1:** Habilitar extensión PHP
Editar `php.ini`:
```ini
extension=pdo_pgsql
extension=pgsql
```
Reiniciar servidor

**Opción 2:** Cambiar a MySQL
Ver "OPCIÓN B" arriba

---

### Error: "SQLSTATE[HY000] [2002] No connection"
**Causa:** Base de datos no está corriendo

**Solución:**
- PostgreSQL: Iniciar servicio PostgreSQL
- MySQL: Iniciar XAMPP/WAMP/MySQL service

---

### Error: "Tienda no encontrada" en subdominio
**Causa:** Tienda no existe o está inactiva

**Solución:**
```bash
php artisan tinker
```
```php
$store = App\Models\Store::where('slug', 'mi-negocio-demo')->first();
$store->is_active = true;
$store->save();
```

---

### Error: Subdominio no funciona
**Causa:** No está configurado en `hosts` o DNS no limpio

**Solución:**
1. Verificar archivo `hosts`
2. Ejecutar: `ipconfig /flushdns`
3. Reiniciar navegador
4. Probar en modo incógnito

---

## 📊 ESTRUCTURA DE ACCESOS

```
┌─────────────────────────────────────────────────────────┐
│                  DOMINIO PRINCIPAL                      │
│              http://localhost:8000                      │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  ┌──────────────┐    ┌─────────────────────────────┐   │
│  │   LANDING    │    │     AUTENTICACIÓN           │   │
│  │   /          │    │  /login  /register          │   │
│  └──────────────┘    └─────────────────────────────┘   │
│                                                         │
│  ┌──────────────────────────────────────────────────┐  │
│  │           ADMIN PANEL (Super Admin)             │  │
│  │         /admin/* (admin@admin.com)              │  │
│  │  • Ver todas las tiendas                        │  │
│  │  • Activar/desactivar tiendas                   │  │
│  │  • Gestionar usuarios globales                  │  │
│  └──────────────────────────────────────────────────┘  │
│                                                         │
│  ┌──────────────────────────────────────────────────┐  │
│  │        PANEL VENDEDOR (Owner de tienda)         │  │
│  │       /panel/* (owner@minegocio.pe)             │  │
│  │  • Gestionar productos de SU tienda             │  │
│  │  • Ver pedidos de SU tienda                     │  │
│  │  • Configurar SU tienda                         │  │
│  └──────────────────────────────────────────────────┘  │
│                                                         │
└─────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────┐
│                  SUBDOMINIOS (TIENDAS)                  │
│       http://{slug}.localhost:8000                      │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  ┌──────────────────────────────────────────────────┐  │
│  │      TIENDA PÚBLICA (Sin autenticación)         │  │
│  │    mi-negocio-demo.localhost:8000               │  │
│  │  • Ver catálogo de productos                    │  │
│  │  • Agregar al carrito                           │  │
│  │  • Realizar pedidos                             │  │
│  │  • Ver términos y condiciones                   │  │
│  └──────────────────────────────────────────────────┘  │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

---

## 🎯 FLUJO DE PRUEBA COMPLETO

### 1. Como Super Admin

```
1. Ir a: http://localhost:8000/login
2. Email: admin@admin.com
3. Password: admin123
4. Click "Iniciar Sesión"
5. Serás redirigido a: /admin/dashboard
6. Ver métricas globales
7. Ir a: /admin/tiendas
8. Ver "Mi Negocio Demo" activa
9. Probar activar/desactivar
```

### 2. Como Owner de Tienda

```
1. Cerrar sesión del admin
2. Ir a: http://localhost:8000/login
3. Email: owner@minegocio.pe
4. Password: password
5. Click "Iniciar Sesión"
6. Serás redirigido a: /panel/dashboard
7. Ver métricas de tu tienda
8. Ir a: /panel/products
9. Crear un producto de prueba
```

### 3. Como Cliente (sin cuenta)

```
1. Ir a: http://mi-negocio-demo.localhost:8000
2. Ver catálogo (si hay productos creados)
3. Click en un producto
4. Ver detalle
5. Agregar al carrito
6. Ir a checkout
7. Completar formulario
8. Confirmar pedido
```

---

## ✅ CHECKLIST DE INICIO

- [ ] Base de datos configurada en `.env`
- [ ] Ejecutado `php artisan migrate`
- [ ] Ejecutado `php artisan db:seed`
- [ ] Archivo `hosts` configurado
- [ ] DNS limpiado con `ipconfig /flushdns`
- [ ] Servidor corriendo con `php artisan serve`
- [ ] `http://localhost:8000` carga correctamente
- [ ] Login admin funciona
- [ ] Login owner funciona
- [ ] Subdominio funciona

---

## 📞 RESUMEN RÁPIDO

| Qué | URL | Email | Password |
|-----|-----|-------|----------|
| **Login Admin** | http://localhost:8000/login | admin@admin.com | admin123 |
| **Panel Admin** | http://localhost:8000/admin/dashboard | - | - |
| **Login Owner** | http://localhost:8000/login | owner@minegocio.pe | password |
| **Panel Owner** | http://localhost:8000/panel/dashboard | - | - |
| **Tienda Pública** | http://mi-negocio-demo.localhost:8000 | (sin login) | - |

---

---

## 🆘 AYUDA ADICIONAL

### Documentación Completa

- **`DOCKER_SETUP.md`** ⭐ - Guía completa Docker + Nginx + 504
- **`INICIO_RAPIDO.txt`** - Inicio rápido sin Docker
- **`QUICK_VERIFY.md`** - Comandos de verificación
- **`TESTING_GUIDE.md`** - Casos de prueba

### Comandos Útiles Docker

```bash
# Ver estado
docker-compose ps

# Ver logs
docker-compose logs -f

# Entrar a PHP
docker exec -it minegocio_php bash

# Ejecutar Artisan
docker exec minegocio_php php artisan tinker

# Reiniciar todo
docker-compose restart

# Limpiar y empezar de cero
docker-compose down -v
docker-compose up -d
```

---

**¿Necesitas ayuda?** Revisa `DOCKER_SETUP.md` para troubleshooting completo del 504. 🔧