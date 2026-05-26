# Changelog - MiNegocio.pe

Todos los cambios notables en este proyecto serán documentados en este archivo.

El formato está basado en [Keep a Changelog](https://keepachangelog.com/es-ES/1.0.0/),
y este proyecto adhiere a [Semantic Versioning](https://semver.org/lang/es/).

---

## [1.1.0] - 2025-01-XX

### 🎉 Añadido

#### Sistema CRUD de Administración Completo

**Gestión de Usuarios:**
- CRUD completo de usuarios (Create, Read, Update, Delete)
- Formulario de creación con opción de crear tienda asociada en una sola operación
- Vista de edición con gestión de tiendas asociadas
- Vista de listado con paginación (20 usuarios por página)
- Validación de email único en el sistema
- Sistema de roles: admin, owner, seller
- Toggle de estado activo/inactivo
- Generación automática de contraseñas cuando no se proporciona
- Protección contra eliminación del último administrador
- Soft deletes para recuperación de datos
- Vinculación/desvinculación de tiendas a usuarios

**Gestión de Tiendas:**
- CRUD completo de tiendas (Create, Read, Update, Delete)
- Formulario de creación con upload de imágenes
- Vista de edición con gestión de usuarios asociados
- Vista de listado con paginación (20 tiendas por página)
- Auto-generación de slug desde nombre de tienda
- Preview en tiempo real de URL de tienda
- Validación de slug único (formato URL-friendly)
- Validación de RUC único (11 dígitos)
- Upload de logo (max 2MB)
- Upload de imagen hero/portada (max 5MB)
- Sistema de imágenes por defecto según categoría de negocio
- Toggle de estado activo/inactivo
- Gestión de planes de suscripción
- Cambio de plan con historial de suscripciones
- Vinculación/desvinculación de usuarios a tiendas
- Soft deletes para recuperación de datos

**Sistema de Imágenes por Defecto:**
- Asignación automática de imágenes según categoría:
  - Restaurante
  - Tienda
  - Farmacia
  - Bodega
  - General (fallback)
- Estructura de directorios en `storage/app/public/defaults/`
- Asignación inteligente: usa imágenes cargadas o asigna por defecto

**Validaciones Implementadas:**
- Email: formato válido, único en sistema
- Slug: solo minúsculas, números y guiones, único considerando soft deletes
- RUC: exactamente 11 dígitos numéricos, único considerando soft deletes
- Contraseña: mínimo 8 caracteres, confirmación requerida
- Imágenes: formatos jpeg/png/jpg/gif, límites de tamaño
- Plan: debe existir en tabla de planes

**Rutas Admin Añadidas:**
```
GET    /admin/users              - Lista de usuarios
GET    /admin/users/create       - Formulario crear usuario
POST   /admin/users              - Guardar nuevo usuario
GET    /admin/users/{user}       - Ver detalles usuario
GET    /admin/users/{user}/edit  - Formulario editar usuario
PUT    /admin/users/{user}       - Actualizar usuario
DELETE /admin/users/{user}       - Eliminar usuario (soft)
PATCH  /admin/users/{user}/toggle - Toggle activo/inactivo
POST   /admin/users/{user}/attach-store - Vincular tienda
DELETE /admin/users/{user}/stores/{store} - Desvincular tienda

GET    /admin/stores                - Lista de tiendas
GET    /admin/stores/create         - Formulario crear tienda
POST   /admin/stores                - Guardar nueva tienda
GET    /admin/stores/{store}        - Ver detalles tienda
GET    /admin/stores/{store}/edit   - Formulario editar tienda
PUT    /admin/stores/{store}        - Actualizar tienda
DELETE /admin/stores/{store}        - Eliminar tienda (soft)
PATCH  /admin/stores/{store}/toggle - Toggle activo/inactivo
PUT    /admin/stores/{store}/plan   - Cambiar plan
POST   /admin/stores/{store}/attach-user - Vincular usuario
DELETE /admin/stores/{store}/users/{user} - Desvincular usuario
```

**Controladores Nuevos/Ampliados:**
- `AdminUsersController` (NUEVO) - 317 líneas
- `AdminStoreController` (AMPLIADO) - 407 líneas

**Vistas Blade Nuevas:**
- `resources/views/admin/users/edit.blade.php` - 289 líneas
- `resources/views/admin/stores/create.blade.php` - 353 líneas
- `resources/views/admin/stores/edit.blade.php` - 432 líneas

**Documentación Nueva:**
- `ADMIN_CRUD_GUIDE.md` - Guía completa del sistema (590 líneas)
- `RESUMEN_IMPLEMENTACION_CRUD.md` - Resumen ejecutivo (468 líneas)
- `CHANGELOG.md` - Registro de cambios

### 🔧 Modificado

**Rutas:**
- Reorganizadas rutas admin en grupos semánticos
- Añadidas rutas RESTful completas para users y stores
- Mejorada organización con prefijos y nombres consistentes

**DashboardController:**
- Renombrado método `getRecentOrders()` público a `getRecentOrdersAjax()` para evitar conflicto con método privado
- Actualizada ruta `/dashboard/orders` para usar nuevo nombre de método

### 🐛 Corregido

- Conflicto de nombres de métodos en `DashboardController`
- Validaciones de unicidad ahora consideran soft deletes
- Protección contra eliminación del último administrador

### 🔒 Seguridad

- Validaciones exhaustivas en formularios (frontend y backend)
- Confirmaciones JavaScript antes de acciones destructivas
- Transacciones DB para operaciones complejas
- Soft deletes para prevenir pérdida de datos
- Validación de formatos (slug, RUC, email)
- Upload seguro de imágenes con validación de tipos y tamaños
- Protección contra eliminación de último admin

### 📊 Métricas de la Actualización

- **Líneas de código PHP:** ~1,500
- **Líneas de Blade:** ~1,100
- **Líneas de documentación:** ~1,200
- **Archivos creados:** 6
- **Archivos modificados:** 3
- **Métodos de controlador:** 20+
- **Rutas admin:** 21

---

## [1.0.0] - 2025-01-XX

### 🎉 Lanzamiento Inicial

**Multi-Tenant Core:**
- Sistema de resolución de tiendas por subdominio
- Middleware `ResolveStoreByDomain`
- Helpers globales `currentStore()` y `hasCurrentStore()`
- Alias humano para URLs amigables (`/slug`)

**Gestión de Tiendas:**
- CRUD básico de tiendas
- Sistema de planes y suscripciones
- Toggle de estado activo/inactivo

**Panel de Vendedor:**
- Dashboard con métricas
- Gestión de productos y categorías
- Gestión de pedidos
- Sistema de pagos
- Comprobantes electrónicos
- WhatsApp integration

**Panel de Admin:**
- Dashboard administrativo
- Vista de tiendas
- Vista de usuarios
- Gestión de planes

**Infraestructura:**
- Docker + Docker Compose
- PostgreSQL
- Nginx con wildcard para subdominios
- Laravel 11
- Tailwind CSS

**Documentación:**
- `README.md`
- `DOCKER_SETUP.md`
- `MULTI_TENANT_DOMAINS.md`
- `TESTING_GUIDE.md`
- `SOLUCION_504.md`

---

## Roadmap

### Próximas Mejoras Planeadas

**Corto Plazo (1-2 semanas):**
- [ ] Tests automatizados para CRUD de usuarios y tiendas
- [ ] Seeders con datos de prueba
- [ ] Optimización de queries con eager loading
- [ ] Búsqueda avanzada con filtros combinados

**Mediano Plazo (1 mes):**
- [ ] Exportación de datos (CSV, Excel)
- [ ] Logs de auditoría para cambios críticos
- [ ] Bulk actions (acciones masivas)
- [ ] Estadísticas y gráficos en dashboard admin

**Largo Plazo (2-3 meses):**
- [ ] API REST para integraciones externas
- [ ] Sistema de notificaciones en tiempo real
- [ ] Cache para mejorar performance
- [ ] Soporte multiidioma (i18n)
- [ ] Sistema de backups automáticos
- [ ] Panel de analytics avanzado

---

## Notas de Migración

### De 1.0.0 a 1.1.0

**Base de Datos:**
No se requieren migraciones adicionales. El sistema usa las tablas existentes:
- `users` (sin cambios)
- `stores` (sin cambios)
- `store_user` (sin cambios)
- `subscriptions` (sin cambios)
- `plans` (sin cambios)

**Storage:**
Crear estructura de directorios para imágenes por defecto:
```bash
mkdir -p storage/app/public/defaults/{restaurante,tienda,farmacia,bodega,general}
```

**Assets:**
Compilar assets si hay cambios en CSS/JS:
```bash
npm run build
```

**Cache:**
Limpiar cache después de actualizar:
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

---

## Contribuciones

Este proyecto es mantenido por el equipo de MiNegocio.pe.

Para reportar bugs o sugerir mejoras, contacta al equipo de desarrollo.

---

**Última actualización:** Enero 2025
**Versión actual:** 1.1.0