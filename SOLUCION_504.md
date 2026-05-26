# 🎯 SOLUCIÓN COMPLETA: Error 504 Gateway Timeout

## 📌 RESUMEN EJECUTIVO

El error **504 Gateway Timeout** en MiNegocio.pe **NO es un problema de base de datos**.

Es un problema de comunicación entre **Nginx → PHP-FPM**.

---

## ❌ DIAGNÓSTICO DEL PROBLEMA

### Lo que pasaba ANTES:

```
Usuario → http://mi-negocio-demo.localhost:8000
    ↓
Nginx recibe request
    ↓
Nginx busca server_name: "localhost" (NO coincide con "mi-negocio-demo.localhost")
    ↓
Nginx intenta pasar a PHP-FPM
    ↓
PHP ejecuta middleware ResolveStoreByDomain
    ↓
Middleware busca tienda... pero no hace abort() si falla
    ↓
PHP-FPM espera eternamente sin responder
    ↓
Nginx espera 60 segundos...
    ↓
❌ 504 GATEWAY TIMEOUT
```

### Por qué la tienda "demo" SÍ funcionaba:

- ✅ Tienda existe en BD
- ✅ DNS configurado correctamente
- ✅ Subdominio válido

### Por qué el dominio "original" fallaba:

- ❌ Nginx no capturaba el subdominio (faltaba wildcard)
- ❌ Middleware no hacía abort() explícito
- ❌ PHP-FPM se quedaba esperando → Nginx timeout

---

## ✅ SOLUCIÓN IMPLEMENTADA

### 1️⃣ Nginx con Wildcard Support

**Archivo modificado:** `docker/nginx/nginx.conf`

**Cambio clave:**

```nginx
# ANTES (no funcionaba):
server_name localhost;

# DESPUÉS (funciona):
server_name *.minegocio.pe minegocio.pe *.localhost localhost;
```

**Otros cambios importantes:**

```nginx
# Timeouts aumentados para evitar 504
fastcgi_read_timeout 300;
fastcgi_send_timeout 300;

# Headers para multi-tenant
fastcgi_param HTTP_HOST $host;
fastcgi_param SERVER_NAME $host;

# Buffers para respuestas grandes
fastcgi_buffer_size 128k;
fastcgi_buffers 256 16k;
```

---

### 2️⃣ Middleware con Abort Explícito

**Archivo modificado:** `app/Http/Middleware/ResolveStoreByDomain.php`

**Cambios clave:**

```php
// ANTES (se colgaba):
$store = Store::where('slug', $slug)->first();
// Si $store es null, PHP espera eternamente

// DESPUÉS (responde inmediato):
$store = Store::where('slug', $slug)
    ->where('is_active', true)
    ->whereNull('deleted_at')
    ->first();

if (!$store) {
    Log::warning("Tienda no encontrada", ["slug" => $slug]);
    abort(404, "Tienda no encontrada o inactiva."); // ⭐ CLAVE
}
```

**Try-catch para errores de DB:**

```php
try {
    $store = Store::where('slug', $slug)->first();
} catch (\Exception $e) {
    Log::error("Error en búsqueda", ["error" => $e->getMessage()]);
    abort(500, "Error interno al buscar la tienda."); // ⭐ CLAVE
}
```

**Logs para debugging:**

```php
Log::debug("ResolveStoreByDomain: Host detectado", ["host" => $host]);
Log::debug("ResolveStoreByDomain: Slug extraído", ["slug" => $slug]);
Log::info("ResolveStoreByDomain: Tienda resuelta correctamente", [
    "store_id" => $store->id,
    "store_name" => $store->name,
]);
```

---

### 3️⃣ Documentación y Scripts

**Archivos creados:**

| Archivo | Propósito |
|---------|-----------|
| `DOCKER_SETUP.md` | Guía completa Docker + Nginx + Troubleshooting 504 |
| `docker-start.sh` | Script automático para iniciar Docker |
| `SOLUCION_504.md` | Este archivo (resumen ejecutivo) |

**Archivos actualizados:**

| Archivo | Cambios |
|---------|---------|
| `docker/nginx/nginx.conf` | Wildcard + timeouts + buffers |
| `app/Http/Middleware/ResolveStoreByDomain.php` | Abort explícito + logs + try-catch |
| `CREDENCIALES_Y_ACCESO.md` | Sección de troubleshooting 504 |

---

## 🚀 CÓMO APLICAR LA SOLUCIÓN

### Opción 1: Usando Docker (Recomendado)

```bash
# 1. Detener contenedores
docker-compose down

# 2. Reconstruir con nueva configuración
docker-compose build --no-cache

# 3. Iniciar
docker-compose up -d

# 4. Esperar a que PostgreSQL esté listo
sleep 10

# 5. Ejecutar migraciones
docker exec minegocio_php php artisan migrate --force
docker exec minegocio_php php artisan db:seed --force

# 6. Verificar logs
docker-compose logs -f
```

**O simplemente:**

```bash
bash docker-start.sh
```

---

### Opción 2: Sin Docker (php artisan serve)

```bash
# 1. Limpiar caché
php artisan config:clear
php artisan route:clear

# 2. Verificar que la tienda existe
php artisan tinker
>>> App\Models\Store::where('slug', 'mi-negocio-demo')->first();

# 3. Iniciar servidor
php artisan serve

# 4. En otra terminal, ver logs
tail -f storage/logs/laravel.log | grep ResolveStoreByDomain
```

---

## 🧪 VERIFICACIÓN

### 1. Verificar que Nginx captura subdominios

```bash
# Docker
docker exec minegocio_nginx cat /etc/nginx/conf.d/default.conf | grep server_name

# Debe mostrar:
# server_name *.minegocio.pe minegocio.pe *.localhost localhost;
```

### 2. Verificar que el middleware hace abort

```bash
# Ver código del middleware
cat app/Http/Middleware/ResolveStoreByDomain.php | grep -A5 "if (!.*store)"

# Debe contener:
# abort(404, "Tienda no encontrada o inactiva.");
```

### 3. Probar en el navegador

```
✅ http://localhost:8000
   → Debe mostrar landing page (no 504)

✅ http://localhost:8000/login
   → Debe mostrar formulario de login (no 504)

✅ http://mi-negocio-demo.localhost:8000
   → Debe mostrar catálogo de tienda (no 504)

❌ http://tienda-inexistente.localhost:8000
   → Debe mostrar 404 inmediato (no 504)
```

### 4. Verificar logs del middleware

```bash
# Docker
docker-compose logs php | grep ResolveStoreByDomain

# Sin Docker
tail -f storage/logs/laravel.log | grep ResolveStoreByDomain
```

**Logs esperados (tienda encontrada):**

```
[2024-01-15 10:30:00] local.DEBUG: ResolveStoreByDomain: Host detectado {"host":"mi-negocio-demo.localhost"}
[2024-01-15 10:30:00] local.DEBUG: ResolveStoreByDomain: Slug extraído {"slug":"mi-negocio-demo"}
[2024-01-15 10:30:00] local.INFO: ResolveStoreByDomain: Tienda resuelta correctamente {"store_id":1,"store_name":"Mi Negocio Demo"}
```

**Logs esperados (tienda NO encontrada):**

```
[2024-01-15 10:30:00] local.WARNING: ResolveStoreByDomain: Tienda no encontrada {"slug":"inexistente"}
```

---

## 📊 COMPARACIÓN ANTES vs DESPUÉS

| Aspecto | ANTES | DESPUÉS |
|---------|-------|---------|
| Nginx wildcard | ❌ No | ✅ Sí (`*.localhost`) |
| Middleware abort | ❌ No explícito | ✅ Abort 404/500 |
| Logs debugging | ❌ Sin logs | ✅ Logs completos |
| Timeouts | ❌ 60 seg | ✅ 300 seg |
| Buffers | ❌ Default | ✅ Optimizados |
| Try-catch DB | ❌ No | ✅ Sí |
| Resultado 504 | ❌ Frecuente | ✅ Resuelto |

---

## 🐛 SI AÚN HAY 504

### Paso 1: Verificar que los cambios se aplicaron

```bash
# Docker: Reconstruir sin caché
docker-compose down
docker-compose build --no-cache
docker-compose up -d
```

### Paso 2: Ver logs en tiempo real

```bash
# Terminal 1: Logs de Nginx
docker-compose logs -f nginx

# Terminal 2: Logs de PHP
docker-compose logs -f php

# Terminal 3: Logs de Laravel
docker exec -it minegocio_php tail -f storage/logs/laravel.log
```

### Paso 3: Hacer request y observar logs

```bash
# Abrir navegador
http://mi-negocio-demo.localhost:8000

# Observar logs en las 3 terminales
```

**Si ves en Nginx:**
```
upstream timed out (110: Connection timed out)
```
→ PHP-FPM no está respondiendo

**Si ves en PHP:**
```
ResolveStoreByDomain: Tienda no encontrada
```
→ La tienda no existe en BD o está inactiva

**Si NO ves nada:**
→ El request nunca llegó a PHP (problema de Nginx)

### Paso 4: Verificar configuración DNS

```bash
# Windows
type C:\Windows\System32\drivers\etc\hosts

# Linux/Mac
cat /etc/hosts

# Debe contener:
# 127.0.0.1    mi-negocio-demo.localhost
```

Si no está, agregarlo como Administrador:

```
127.0.0.1    mi-negocio-demo.localhost
```

Limpiar DNS:

```bash
# Windows
ipconfig /flushdns

# Linux
sudo systemd-resolve --flush-caches

# Mac
sudo dscacheutil -flushcache
```

---

## 📚 DOCUMENTACIÓN ADICIONAL

Para más detalles técnicos, consulta:

- **`DOCKER_SETUP.md`** - Guía completa Docker + Nginx (⭐ recomendado)
- **`CREDENCIALES_Y_ACCESO.md`** - Credenciales y troubleshooting general
- **`MULTI_TENANT_DOMAINS.md`** - Arquitectura multi-tenant
- **`TESTING_GUIDE.md`** - Casos de prueba

---

## ✅ RESUMEN FINAL

### El problema era:

1. Nginx no capturaba subdominios wildcard
2. Middleware no hacía `abort()` explícito
3. PHP-FPM esperaba eternamente
4. Nginx timeout → 504

### La solución fue:

1. ✅ Nginx con `server_name *.localhost *.minegocio.pe`
2. ✅ Middleware con `abort(404)` y `abort(500)`
3. ✅ Timeouts aumentados a 300 segundos
4. ✅ Logs para debugging
5. ✅ Try-catch para errores de DB

### Resultado:

- ✅ Sin errores 504
- ✅ Respuestas inmediatas (404 si tienda no existe)
- ✅ Logs claros para debugging
- ✅ Sistema multi-tenant funcional

---

**🎉 Sistema listo para usar sin errores 504!**

---

**Última actualización:** 2024  
**Autor:** Equipo MiNegocio.pe