#!/bin/bash

echo "========================================"
echo "   MiNegocio.pe - Docker Startup"
echo "========================================"
echo ""

# Colores para output
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Función para imprimir con color
print_success() {
    echo -e "${GREEN}✓${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}⚠${NC} $1"
}

print_error() {
    echo -e "${RED}✗${NC} $1"
}

# Paso 1: Detener contenedores existentes
echo "[1/7] Deteniendo contenedores existentes..."
docker-compose down 2>/dev/null
print_success "Contenedores detenidos"
echo ""

# Paso 2: Verificar que docker-compose.yml existe
echo "[2/7] Verificando configuración..."
if [ ! -f "docker-compose.yml" ]; then
    print_error "No se encuentra docker-compose.yml"
    exit 1
fi
print_success "Configuración encontrada"
echo ""

# Paso 3: Construir imágenes
echo "[3/7] Construyendo imágenes Docker..."
docker-compose build --no-cache
if [ $? -ne 0 ]; then
    print_error "Error al construir imágenes"
    exit 1
fi
print_success "Imágenes construidas"
echo ""

# Paso 4: Iniciar contenedores
echo "[4/7] Iniciando contenedores..."
docker-compose up -d
if [ $? -ne 0 ]; then
    print_error "Error al iniciar contenedores"
    exit 1
fi
print_success "Contenedores iniciados"
echo ""

# Paso 5: Esperar a que PostgreSQL esté listo
echo "[5/7] Esperando a que PostgreSQL esté listo..."
max_attempts=30
attempt=0
while [ $attempt -lt $max_attempts ]; do
    docker exec minegocio_postgres pg_isready -U postgres >/dev/null 2>&1
    if [ $? -eq 0 ]; then
        print_success "PostgreSQL está listo"
        break
    fi
    attempt=$((attempt + 1))
    echo -n "."
    sleep 1
done
echo ""

if [ $attempt -eq $max_attempts ]; then
    print_error "PostgreSQL no está respondiendo después de $max_attempts segundos"
    print_warning "Puedes verificar los logs con: docker-compose logs postgres"
    exit 1
fi
echo ""

# Paso 6: Ejecutar migraciones y seeders
echo "[6/7] Ejecutando migraciones..."
docker exec minegocio_php php artisan config:clear
docker exec minegocio_php php artisan migrate --force
if [ $? -ne 0 ]; then
    print_error "Error al ejecutar migraciones"
    print_warning "Verifica la configuración de la base de datos en .env"
    exit 1
fi
print_success "Migraciones completadas"
echo ""

echo "Ejecutando seeders..."
docker exec minegocio_php php artisan db:seed --force
if [ $? -ne 0 ]; then
    print_warning "Seeders fallaron (puede que ya existan los datos)"
else
    print_success "Seeders completados"
fi
echo ""

# Paso 7: Verificar estado
echo "[7/7] Verificando estado de contenedores..."
echo ""
docker-compose ps
echo ""

# Verificar que los contenedores estén corriendo
nginx_running=$(docker ps | grep minegocio_nginx | wc -l)
php_running=$(docker ps | grep minegocio_php | wc -l)
postgres_running=$(docker ps | grep minegocio_postgres | wc -l)

if [ $nginx_running -eq 0 ] || [ $php_running -eq 0 ] || [ $postgres_running -eq 0 ]; then
    print_error "Algunos contenedores no están corriendo"
    echo ""
    echo "Ver logs con: docker-compose logs -f"
    exit 1
fi

echo "========================================"
echo "   ✓ Sistema iniciado correctamente"
echo "========================================"
echo ""
echo "URLs de acceso:"
echo ""
echo "  Dominio Principal:"
echo "    http://localhost:8000"
echo ""
echo "  Panel Admin:"
echo "    http://localhost:8000/login"
echo "    Email: admin@admin.com"
echo "    Pass:  admin123"
echo ""
echo "  Panel Owner:"
echo "    http://localhost:8000/login"
echo "    Email: owner@minegocio.pe"
echo "    Pass:  password"
echo ""
echo "  Tienda Demo (subdominio):"
echo "    http://mi-negocio-demo.localhost:8000"
echo ""
echo "========================================"
echo "Comandos útiles:"
echo "========================================"
echo ""
echo "  Ver logs en tiempo real:"
echo "    docker-compose logs -f"
echo ""
echo "  Entrar al contenedor PHP:"
echo "    docker exec -it minegocio_php bash"
echo ""
echo "  Ejecutar Artisan:"
echo "    docker exec minegocio_php php artisan [comando]"
echo ""
echo "  Detener sistema:"
echo "    docker-compose down"
echo ""
echo "========================================"
echo ""
print_warning "Recuerda configurar el archivo hosts:"
echo "  C:\\Windows\\System32\\drivers\\etc\\hosts (Windows)"
echo "  /etc/hosts (Linux/Mac)"
echo ""
echo "Agregar:"
echo "  127.0.0.1    mi-negocio-demo.localhost"
echo ""
print_success "Sistema listo para usar! 🚀"
echo ""
