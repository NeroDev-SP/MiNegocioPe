-- Script SQL para crear tabla pivot store_user
-- Este script es para ejecutar manualmente en caso de que las migraciones fallen

-- Crear tabla store_user si no existe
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

-- Crear índices para mejorar performance
CREATE INDEX IF NOT EXISTS store_user_user_id_index ON store_user(user_id);
CREATE INDEX IF NOT EXISTS store_user_store_id_index ON store_user(store_id);

-- Comentarios para documentación
COMMENT ON TABLE store_user IS 'Tabla pivot Many-to-Many entre users y stores';
COMMENT ON COLUMN store_user.user_id IS 'ID del usuario asociado';
COMMENT ON COLUMN store_user.store_id IS 'ID de la tienda asociada';

-- Verificar que la tabla fue creada correctamente
SELECT
    table_name,
    column_name,
    data_type,
    is_nullable
FROM
    information_schema.columns
WHERE
    table_name = 'store_user'
ORDER BY
    ordinal_position;

-- Mostrar constraints
SELECT
    con.conname AS constraint_name,
    con.contype AS constraint_type,
    CASE
        WHEN con.contype = 'f' THEN 'FOREIGN KEY'
        WHEN con.contype = 'p' THEN 'PRIMARY KEY'
        WHEN con.contype = 'u' THEN 'UNIQUE'
        WHEN con.contype = 'c' THEN 'CHECK'
        ELSE con.contype::text
    END AS constraint_description
FROM
    pg_constraint con
    INNER JOIN pg_class rel ON rel.oid = con.conrelid
WHERE
    rel.relname = 'store_user';
