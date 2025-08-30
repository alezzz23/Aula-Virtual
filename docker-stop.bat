@echo off
REM Script para detener Aula Virtual Docker
REM Autor: Aula Virtual Team

echo ========================================
echo    AULA VIRTUAL - DOCKER SHUTDOWN
echo ========================================
echo.

REM Verificar si Docker está ejecutándose
docker version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Docker no está ejecutándose o no está instalado.
    pause
    exit /b 1
)

echo Deteniendo servicios de Aula Virtual...
echo.

REM Detener y remover contenedores
docker-compose down

if %errorlevel% equ 0 (
    echo.
    echo ========================================
    echo    SERVICIOS DETENIDOS CORRECTAMENTE
    echo ========================================
    echo.
    echo Los datos se mantienen en los volúmenes de Docker.
    echo Para eliminar también los volúmenes: docker-compose down -v
    echo.
) else (
    echo.
    echo ERROR: Falló al detener los servicios.
    echo Revisa los logs con: docker-compose logs
)

echo Presiona cualquier tecla para salir...
pause >nul