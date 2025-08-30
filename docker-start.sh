#!/bin/bash
# Script para iniciar Aula Virtual con Docker
# Autor: Aula Virtual Team

set -e

echo "========================================"
echo "    AULA VIRTUAL - DOCKER STARTUP"
echo "========================================"
echo

# Verificar si Docker está ejecutándose
if ! docker version >/dev/null 2>&1; then
    echo "ERROR: Docker no está ejecutándose o no está instalado."
    echo "Por favor, inicia Docker e intenta nuevamente."
    exit 1
fi

# Verificar si existe el archivo .env
if [ ! -f ".env" ]; then
    echo "ADVERTENCIA: No se encontró el archivo .env"
    echo "Copiando .env.example a .env..."
    cp ".env.example" ".env"
    echo
    echo "IMPORTANTE: Revisa y modifica el archivo .env con tus configuraciones."
    read -p "Presiona Enter para continuar..."
fi

echo "Iniciando servicios de Aula Virtual..."
echo

# Construir e iniciar los contenedores
if docker-compose up -d --build; then
    echo
    echo "========================================"
    echo "    SERVICIOS INICIADOS CORRECTAMENTE"
    echo "========================================"
    echo
    echo "Aplicación Web: http://localhost:8080"
    echo "phpMyAdmin:    http://localhost:8081"
    echo
    echo "Para ver los logs: docker-compose logs -f"
    echo "Para detener:   docker-compose down"
    echo
else
    echo
    echo "ERROR: Falló al iniciar los servicios."
    echo "Revisa los logs con: docker-compose logs"
    exit 1
fi

echo "Servicios iniciados exitosamente."