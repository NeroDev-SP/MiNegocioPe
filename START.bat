@echo off
echo ========================================
echo    MiNegocio.pe - Inicio Rapido
echo ========================================
echo.

echo [1/5] Limpiando cache...
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo.
echo [2/5] Verificando base de datos...
php artisan tinker --execute="echo 'Conexion OK';" 2>nul
if errorlevel 1 (
    echo.
    echo ERROR: No se puede conectar a la base de datos
    echo.
    echo Por favor verifica:
    echo 1. PostgreSQL/MySQL esta corriendo
    echo 2. Configuracion de .env es correcta
    echo 3. La base de datos existe
    echo.
    echo Ejecuta manualmente:
    echo   php artisan migrate
    echo   php artisan db:seed
    echo.
    pause
    exit /b 1
)

echo.
echo [3/5] Verificando migraciones...
php artisan migrate:status 2>nul | findstr /C:"Ran?" >nul
if errorlevel 1 (
    echo Ejecutando migraciones...
    php artisan migrate --force
    echo Ejecutando seeders...
    php artisan db:seed --force
)

echo.
echo [4/5] Regenerando autoload...
composer dump-autoload --quiet

echo.
echo [5/5] Iniciando servidor...
echo.
echo ========================================
echo    SERVIDOR INICIADO
echo ========================================
echo.
echo URLs de acceso:
echo.
echo DOMINIO PRINCIPAL:
echo   http://localhost:8000
echo.
echo PANEL ADMIN:
echo   http://localhost:8000/login
echo   Email: admin@admin.com
echo   Pass:  admin123
echo.
echo PANEL OWNER:
echo   http://localhost:8000/login
echo   Email: owner@minegocio.pe
echo   Pass:  password
echo.
echo TIENDA DEMO:
echo   http://mi-negocio-demo.localhost:8000
echo   (Configura hosts primero!)
echo.
echo ========================================
echo Presiona Ctrl+C para detener el servidor
echo ========================================
echo.

php artisan serve
