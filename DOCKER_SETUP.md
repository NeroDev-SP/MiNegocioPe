# 🐳 Configuración Docker + Nginx Multi-Tenant

## 🎯 Problema Común: 504 Gateway Timeout

### ¿Por qué ocurre?

El error **504 Gateway Timeout** en entornos Docker multi-tenant ocurre cuando:

1. ❌ Nginx no está configurado para **wildcards** (`*.minegocio.pe`)
2. ❌ El middleware no hace `abort()` explícito cuando no encuentra tienda
3. ❌ PHP-FPM tarda mucho en responder (timeouts muy cortos)
4. ❌ DNS local no está configurado para subdominios

**IMPORTANTE:** 504 NO es un error de base de datos. Es un problema de comunicación Nginx ↔ PHP-FPM.

---

## ✅ Solución Implementada

### 1️⃣ Nginx con Wildcard Support

**Archivo:** `docker/nginx/nginx.conf`

**Cambios clave:**

```nginx
server {
    listen 80;
    # ⭐ WILDCARD para capturar todos los subdominios
    server_name *.minegocio.pe minegocio.pe *.localhost localhost;
    
    # ⭐ Aumentar timeouts para evitar 504
    fastcgi_read_timeout 300;
    fastcgi_send_timeout 300;
    
    location ~ \.php$ {
        fastcgi_pass php:9000;
        
        # ⭐ Headers para multi-tenant
        fastcgi_param HTTP_HOST $host;
        fastcgi_param SERVER_NAME $host;
        
        # ⭐ Buffers para respuestas grandes
        fastcgi_buffer_size 128k;
        fastcgi_buffers 256 16k;
    }
}
```

### 2️⃣ Middleware con Abort Explícito

**Archivo:** `app/Http/Middleware/ResolveStoreByDomain.php`

**Cambios clave:**

```php
// ⭐ Abort explícito si no encuentra tienda
if (!$store) {
    Log::warning("Tienda no encontrada", ["slug" => $slug]);
    abort(404, "Tienda no encontrada o inactiva.");
}

// ⭐ Try-catch para errores de DB
try {
    $store = Store::where('slug', $slug)
        ->where('is_active', true)
        ->whereNull('deleted_at')
        ->first();
} catch (\Exception $e) {
    Log::error("Error en búsqueda", ["error" => $e->getMessage()]);
    abort(500, "Error interno al buscar la tienda.");
}
```

---

## 🚀 Configuración Paso a Paso

### PASO 1: Configurar Hosts (Windows)

**Editar como Administrador:** `C:\Windows\System32\drivers\etc\hosts`

```
127.0.0.1    minegocio.pe
127.0.0.1    mi-negocio-demo.localhost
127.0.0.1    juanita.localhost
127.0.0.1    otra-tienda.localhost
```

**Limpiar DNS:**
```cmd
ipconfig /flushdns
```

---

### PASO 2: Configurar .env para Docker

```env
APP_NAME=MiNegocio
APP_ENV=local
APP_KEY=base64:... # Generar con: php artisan key:generate
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=postgres          # ⭐ Nombre del servicio en docker-compose
DB_PORT=5432
DB_DATABASE=minegociope
DB_USERNAME=postgres
DB_PASSWORD=postgres

LOG_CHANNEL=stack
LOG_LEVEL=debug           # ⭐ Para ver logs del middleware
```

---

### PASO 3: Iniciar Docker

```bash
# Detener contenedores existentes
docker-compose down

# Reconstruir imágenes (si cambiaste Dockerfile)
docker-compose build --no-cache

# Iniciar contenedores
docker-compose up -d

# Ver logs en tiempo real
docker-compose logs -f

# Ver solo logs de Nginx
docker-compose logs -f nginx

# Ver solo logs de PHP
docker-compose logs -f php
```

---

### PASO 4: Ejecutar Migraciones dentro del Contenedor

```bash
# Entrar al contenedor PHP
docker exec -it minegocio_php bash

# Dentro del contenedor:
php artisan config:clear
php artisan migrate
php artisan db:seed

# Verificar que las tiendas existen
php artisan tinker
>>> App\Models\Store::where('is_active', true)->get(['id', 'slug', 'name']);

# Salir del contenedor
exit
```

---

### PASO 5: Verificar Configuración

#### A. Verificar que Nginx esté corriendo

```bash
docker ps
```

Debe mostrar:
```
CONTAINER ID   IMAGE            STATUS         PORTS
xxxxx          minegocio_nginx  Up 2 minutes   0.0.0.0:8000->80/tcp
xxxxx          minegocio_php    Up 2 minutes   9000/tcp
xxxxx          minegocio_postgres  Up 2 minutes   5432/tcp
```

#### B. Verificar logs de Nginx

```bash
docker-compose logs nginx | tail -50
```

Si hay errores 504, verás:
```
nginx_1  | 2024/01/15 10:30:00 [error] upstream timed out (110: Connection timed out)
```

#### C. Verificar logs de PHP

```bash
docker-compose logs php | grep "ResolveStoreByDomain"
```

Debe mostrar:
```
[2024-01-15 10:30:00] local.DEBUG: ResolveStoreByDomain: Host detectado {"host":"mi-negocio-demo.localhost"}
[2024-01-15 10:30:00] local.DEBUG: ResolveStoreByDomain: Slug extraído {"slug":"mi-negocio-demo"}
[2024-01-15 10:30:00] local.INFO: ResolveStoreByDomain: Tienda resuelta correctamente {"store_id":1,"store_name":"Mi Negocio Demo"}
```

#### D. Probar URLs en el navegador

**Dominio Principal:**
```
http://localhost:8000
→ Debe mostrar: Landing page ✅
```

**Panel Admin:**
```
http://localhost:8000/login
→ Email: admin@admin.com
→ Pass: admin123
→ Debe redirigir a: /admin/dashboard ✅
```

**Tienda Demo (Subdominio):**
```
http://mi-negocio-demo.localhost:8000
→ Debe mostrar: Catálogo de la tienda ✅
```

---

## 🐛 Troubleshooting

### Error: 504 Gateway Timeout

**Síntoma:** La página se queda cargando y después de ~60 segundos muestra "504 Gateway Timeout"

**Causas posibles:**

1. **Nginx no puede comunicarse con PHP-FPM**
   ```bash
   # Verificar que PHP esté corriendo
   docker exec -it minegocio_php ps aux | grep php-fpm
   
   # Debe mostrar procesos php-fpm activos
   ```

2. **Middleware se cuelga esperando DB**
   ```bash
   # Ver logs de PHP en tiempo real
   docker-compose logs -f php
   
   # Buscar líneas como:
   # "ResolveStoreByDomain: Tienda no encontrada"
   ```

3. **Timeouts de Nginx muy cortos**
   ```bash
   # Verificar que nginx.conf tenga:
   docker exec minegocio_nginx cat /etc/nginx/conf.d/default.conf | grep timeout
   
   # Debe mostrar:
   # fastcgi_read_timeout 300;
   # fastcgi_send_timeout 300;
   ```

**Solución:**
```bash
# 1. Reiniciar contenedores
docker-compose restart

# 2. Verificar configuración de Nginx
docker exec minegocio_nginx nginx -t

# 3. Ver logs en tiempo real
docker-compose logs -f

# 4. Si persiste, reconstruir todo
docker-compose down
docker-compose build --no-cache
docker-compose up -d
```

---

### Error: "Tienda no encontrada" en subdominio válido

**Síntoma:** `http://mi-negocio-demo.localhost:8000` muestra 404

**Causa:** La tienda no existe en la DB o está inactiva

**Solución:**
```bash
docker exec -it minegocio_php php artisan tinker
```

```php
// Verificar que la tienda existe
$store = App\Models\Store::where('slug', 'mi-negocio-demo')->first();

// Si no existe, crearla
if (!$store) {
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
}

// Si existe pero está inactiva
if ($store && !$store->is_active) {
    $store->update(['is_active' => true]);
}
```

---

### Error: Subdominio no resuelve (DNS)

**Síntoma:** `http://mi-negocio-demo.localhost:8000` no carga (timeout del navegador)

**Causa:** DNS local no está configurado

**Solución:**

1. **Verificar archivo hosts:**
   ```bash
   # Windows
   type C:\Windows\System32\drivers\etc\hosts
   
   # Debe contener:
   # 127.0.0.1    mi-negocio-demo.localhost
   ```

2. **Si no está, agregarlo como Admin:**
   ```
   127.0.0.1    mi-negocio-demo.localhost
   ```

3. **Limpiar DNS:**
   ```cmd
   ipconfig /flushdns
   ```

4. **Reiniciar navegador**

---

### Error: "could not find driver (pgsql)"

**Síntoma:** Error al hacer migraciones o seeders

**Causa:** PHP no tiene la extensión `pdo_pgsql` instalada

**Solución:**
```bash
# Verificar extensiones PHP
docker exec minegocio_php php -m | grep pdo_pgsql

# Si no aparece, revisar Dockerfile
# Debe tener:
# RUN docker-php-ext-install pdo pdo_pgsql

# Reconstruir imagen
docker-compose build --no-cache php
docker-compose up -d
```

---

### Error: "SQLSTATE[08006] No connection"

**Síntoma:** No puede conectar a PostgreSQL

**Causa:** El contenedor `postgres` no está listo

**Solución:**
```bash
# Verificar que postgres esté healthy
docker ps | grep postgres

# Debe mostrar: Up X minutes (healthy)

# Si no está healthy, ver logs
docker-compose logs postgres

# Esperar a que termine de inicializar
docker-compose up -d postgres
sleep 10

# Reintentar migraciones
docker exec minegocio_php php artisan migrate
```

---

## 📊 Verificación de Logs

### Ver todos los logs del sistema

```bash
# Logs de todos los contenedores
docker-compose logs -f

# Solo últimas 100 líneas
docker-compose logs --tail=100

# Solo logs de errores
docker-compose logs | grep -i error
```

### Logs específicos del middleware

```bash
# Ver logs de resolución de tiendas
docker exec minegocio_php tail -f storage/logs/laravel.log | grep ResolveStoreByDomain
```

Ejemplo de logs correctos:
```
[2024-01-15 10:30:00] local.DEBUG: ResolveStoreByDomain: Host detectado {"host":"mi-negocio-demo.localhost"}
[2024-01-15 10:30:00] local.DEBUG: ResolveStoreByDomain: Dominio base {"base_domain":"localhost"}
[2024-01-15 10:30:00] local.DEBUG: ResolveStoreByDomain: Slug extraído {"slug":"mi-negocio-demo"}
[2024-01-15 10:30:00] local.DEBUG: ResolveStoreByDomain: Búsqueda completada {"slug":"mi-negocio-demo","found":true,"store_id":1,"store_name":"Mi Negocio Demo"}
[2024-01-15 10:30:00] local.INFO: ResolveStoreByDomain: Tienda resuelta correctamente {"store_id":1,"store_name":"Mi Negocio Demo","store_slug":"mi-negocio-demo"}
```

---

## 🔧 Comandos Útiles Docker

```bash
# Ver estado de contenedores
docker-compose ps

# Reiniciar un contenedor específico
docker-compose restart nginx

# Entrar a bash del contenedor PHP
docker exec -it minegocio_php bash

# Ejecutar comando Laravel directamente
docker exec minegocio_php php artisan route:list

# Ver uso de recursos
docker stats

# Limpiar todo (¡cuidado! elimina datos)
docker-compose down -v

# Ver red de Docker
docker network inspect minegocio_network

# Reconstruir sin caché
docker-compose build --no-cache

# Ver logs de errores de Nginx
docker exec minegocio_nginx cat /var/log/nginx/minegocio_error.log
```

---

## 🎯 Checklist de Configuración

- [ ] `docker-compose.yml` tiene servicios: `postgres`, `php`, `nginx`
- [ ] `nginx.conf` tiene `server_name *.minegocio.pe *.localhost`
- [ ] `nginx.conf` tiene `fastcgi_read_timeout 300`
- [ ] `.env` tiene `DB_HOST=postgres` (nombre del servicio)
- [ ] Archivo `hosts` tiene entradas para subdominios
- [ ] DNS limpiado con `ipconfig /flushdns`
- [ ] Contenedores corriendo: `docker-compose ps`
- [ ] Migraciones ejecutadas dentro del contenedor
- [ ] Seeders ejecutados (usuarios y tiendas creadas)
- [ ] Logs no muestran errores: `docker-compose logs`
- [ ] `http://localhost:8000` carga correctamente
- [ ] Login admin funciona
- [ ] Subdominio de tienda carga correctamente

---

## 🌐 Arquitectura Docker

```
┌─────────────────────────────────────────────────────────────┐
│                         HOST                                │
│                    Windows/Linux                            │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Navegador → http://localhost:8000                          │
│                      ↓                                      │
│  ┌───────────────────────────────────────────────────────┐ │
│  │         Docker Network (minegocio_network)            │ │
│  │                                                       │ │
│  │  ┌──────────────┐    ┌──────────────┐   ┌─────────┐ │ │
│  │  │   NGINX      │    │     PHP      │   │ POSTGRES│ │ │
│  │  │   :80        │───▶│   :9000      │──▶│  :5432  │ │ │
│  │  │   (puerto    │    │  (PHP-FPM)   │   │  (DB)   │ │ │
│  │  │    8000)     │    │              │   │         │ │ │
│  │  └──────────────┘    └──────────────┘   └─────────┘ │ │
│  │                                                       │ │
│  │  • Nginx recibe request HTTP                         │ │
│  │  • Pasa a PHP-FPM via fastcgi_pass                   │ │
│  │  • PHP ejecuta Laravel (middleware, controllers)     │ │
│  │  • Laravel consulta PostgreSQL                       │ │
│  │  • Respuesta vuelve: PHP → Nginx → Navegador         │ │
│  │                                                       │ │
│  └───────────────────────────────────────────────────────┘ │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

---

## 📚 Referencias

- **Nginx Docs:** https://nginx.org/en/docs/
- **Docker Compose Docs:** https://docs.docker.com/compose/
- **Laravel Docs:** https://laravel.com/docs
- **PostgreSQL Docs:** https://www.postgresql.org/docs/

---

## ✅ Resultado Final

Si todo está configurado correctamente:

✅ `http://localhost:8000` → Landing page  
✅ `http://localhost:8000/login` → Login funciona  
✅ `http://localhost:8000/admin/dashboard` → Panel admin  
✅ `http://localhost:8000/panel/dashboard` → Panel owner  
✅ `http://mi-negocio-demo.localhost:8000` → Tienda pública  

**Sin errores 504 Gateway Timeout** 🎉

---

**Última actualización:** 2024  
**Autor:** Equipo MiNegocio.pe