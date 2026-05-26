# 🚨 Pasos Inmediatos para Solucionar el Error

## Error Actual
```
Illuminate\Database\Eloquent\RelationNotFoundException
Call to undefined relationship [stores] on model [App\Models\User].
```

## ✅ Solución Implementada

Ya he actualizado los modelos `User` y `Store` para incluir las relaciones Many-to-Many. Ahora solo necesitas **crear la tabla pivot en la base de datos**.

---

## 🎯 PASOS A SEGUIR

### Opción 1: Con Docker (RECOMENDADO)

#### Paso 1: Levantar los contenedores
```bash
cd C:\Users\ASUS\projects\MiNegocioPe
docker-compose up -d
```

#### Paso 2: Ejecutar la migración
```bash
docker-compose exec app php artisan migrate
```

#### Paso 3: Verificar que funcionó
```bash
# Acceder a PostgreSQL
docker-compose exec postgres psql -U postgres -d minegociope

# Dentro de psql, ejecutar:
\dt store_user
\d store_user

# Salir con:
\q
```

---

### Opción 2: Sin Docker (Ejecutar SQL Manualmente)

#### Paso 1: Conectar a PostgreSQL
Usa tu cliente PostgreSQL favorito (pgAdmin, DBeaver, TablePlus, etc.) y conecta a la base de datos `minegociope`.

#### Paso 2: Ejecutar este SQL

```sql
-- Crear tabla store_user
CREATE TABLE IF NOT EXISTS store_user (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT NOT NULL,
    store_id BIGINT NOT NULL,
    created_at TIMESTAMP(0) WITHOUT TIME ZONE NULL,
    updated_at TIMESTAMP(0) WITHOUT TIME ZONE NULL,

    -- Foreign keys
    CONSTRAINT store_user_user_id_foreign
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    CONSTRAINT store_user_store_id_foreign
        FOREIGN KEY (store_id)
        REFERENCES stores(id)
        ON DELETE CASCADE,

    -- Unique constraint para evitar duplicados
    CONSTRAINT store_user_user_id_store_id_unique
        UNIQUE (user_id, store_id)
);

-- Crear índices para performance
CREATE INDEX IF NOT EXISTS store_user_user_id_index ON store_user(user_id);
CREATE INDEX IF NOT EXISTS store_user_store_id_index ON store_user(store_id);
```

#### Paso 3: Verificar
```sql
SELECT * FROM store_user;
```

---

### Opción 3: Migrar Datos Existentes (Si ya tienes usuarios con store_id)

Si tus usuarios ya tienen un campo `store_id` en la tabla `users`, necesitas migrar esos datos a la tabla pivot:

```sql
-- Primero crea la tabla store_user (usa el SQL de arriba)

-- Luego migra los datos existentes
INSERT INTO store_user (user_id, store_id, created_at, updated_at)
SELECT 
    id as user_id,
    store_id,
    created_at,
    updated_at
FROM users
WHERE store_id IS NOT NULL
ON CONFLICT (user_id, store_id) DO NOTHING;

-- Verificar
SELECT 
    u.name,
    u.email,
    s.name as store_name,
    su.created_at as associated_at
FROM store_user su
JOIN users u ON su.user_id = u.id
JOIN stores s ON su.store_id = s.id;
```

---

## 🔍 Verificación Final

Una vez creada la tabla, recarga la página:
```
http://localhost:8000/admin/users
```

**Deberías ver:**
- ✅ Lista de usuarios sin errores
- ✅ Tiendas asociadas a cada usuario
- ✅ Posibilidad de crear nuevos usuarios

---

## 📊 Qué se ha implementado

### Archivos Modificados:

1. **`app/Models/User.php`**
   - ✅ Añadida relación `stores()` Many-to-Many
   
2. **`app/Models/Store.php`**
   - ✅ Cambiada relación `users()` de `hasMany` a `belongsToMany`
   - ✅ Añadidos campos `business_category` y `hero_image_path` al fillable

3. **`database/migrations/2026_01_17_025712_create_store_user_table.php`**
   - ✅ Nueva migración para tabla pivot

4. **`database/migrations/CREATE_STORE_USER_TABLE.sql`**
   - ✅ Script SQL manual para ejecutar si las migraciones fallan

---

## 🐛 Troubleshooting

### Error: "could not find driver"
**Solución:** Estás intentando ejecutar migraciones sin Docker. Usa la Opción 2 (SQL manual).

### Error: "relation store_user already exists"
**Solución:** La tabla ya existe, no hagas nada. Solo recarga la página.

### Error: "foreign key violation"
**Solución:** Verifica que las tablas `users` y `stores` existan antes de crear `store_user`.

### Los usuarios no muestran tiendas
**Solución:** Necesitas migrar datos existentes. Usa la Opción 3.

---

## 🎉 Resultado Esperado

Una vez completados los pasos, tendrás:

- ✅ Sistema CRUD de usuarios funcionando
- ✅ Sistema CRUD de tiendas funcionando
- ✅ Relación Many-to-Many operativa
- ✅ Un usuario puede estar en múltiples tiendas
- ✅ Una tienda puede tener múltiples usuarios
- ✅ Panel de administración completo

---

## 📞 Si necesitas ayuda

1. Verifica los logs: `storage/logs/laravel.log`
2. Revisa la consola de Docker: `docker-compose logs app`
3. Ejecuta: `php artisan tinker` y prueba:
   ```php
   User::with('stores')->first();
   Store::with('users')->first();
   ```

---

**Última actualización:** Enero 2025  
**Autor:** Sistema de IA - MiNegocio.pe