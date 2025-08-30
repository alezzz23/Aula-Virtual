@echo off
REM Script para iniciar Aula Virtual con Docker
REM Autor: Aula Virtual Team

echo ========================================
echo    AULA VIRTUAL - DOCKER STARTUP
echo ========================================
echo.

REM Verificar si Docker está ejecutándose
docker version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Docker no está ejecutándose o no está instalado.
    echo Por favor, inicia Docker Desktop e intenta nuevamente.
    pause
    exit /b 1
)

REM Verificar si existe el archivo .env
if not exist ".env" (
    echo ADVERTENCIA: No se encontró el archivo .env
    echo Copiando .env.example a .env...
    copy ".env.example" ".env"
    echo.
    echo IMPORTANTE: Revisa y modifica el archivo .env con tus configuraciones.
    echo Presiona cualquier tecla para continuar...
    pause >nul
)

echo Iniciando servicios de Aula Virtual...
echo.

REM Construir e iniciar los contenedores
docker-compose up -d --build

if %errorlevel% equ 0 (
    echo.
    echo ========================================
    echo    SERVICIOS INICIADOS CORRECTAMENTE
    echo ========================================
    echo.
    echo Aplicación Web: http://localhost:8080
    echo phpMyAdmin:    http://localhost:8081
    echo.
    echo Para ver los logs: docker-compose logs -f
    echo Para detener:   docker-compose down
    echo.
) else (
    echo.
    echo ERROR: Falló al iniciar los servicios.
    echo Revisa los logs con: docker-compose logs
)

echo Presiona cualquier tecla para salir...
pause >nul