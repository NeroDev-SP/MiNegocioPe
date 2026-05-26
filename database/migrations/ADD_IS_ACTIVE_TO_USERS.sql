-- Script SQL para añadir columna is_active a la tabla users
-- Ejecutar este script manualmente en PostgreSQL

-- 1. Añadir columna is_active con valor por defecto true
ALTER TABLE users
ADD COLUMN IF NOT EXISTS is_active BOOLEAN DEFAULT true NOT NULL;

-- 2. Crear índice para mejorar performance en búsquedas por is_active
CREATE INDEX IF NOT EXISTS users_is_active_index ON users(is_active);

-- 3. Actualizar todos los usuarios existentes para que estén activos
UPDATE users SET is_active = true WHERE is_active IS NULL;

-- 4. Verificar que la columna fue creada correctamente
SELECT
    column_name,
    data_type,
    is_nullable,
    column_default
FROM
    information_schema.columns
WHERE
    table_name = 'users'
    AND column_name = 'is_active';

-- 5. Verificar usuarios activos
SELECT
    id,
    name,
    email,
    role,
    is_active,
    created_at
FROM
    users
ORDER BY
    created_at DESC
LIMIT 10;

-- RESULTADO ESPERADO:
-- Todos los usuarios deberían tener is_active = true
-- La columna debería ser de tipo boolean
-- El índice debería estar creado

-- NOTAS:
-- - Ejecutar en orden (líneas 6, 9, 12)
-- - Las queries de verificación (líneas 15 y 27) son opcionales
-- - Si ya ejecutaste la migración de Laravel, este script no es necesario
