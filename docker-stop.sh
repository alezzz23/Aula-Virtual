#!/bin/bash
# Script para detener Aula Virtual Docker
# Autor: Aula Virtual Team

set -e

echo "========================================"
echo "    AULA VIRTUAL - DOCKER SHUTDOWN"
echo "========================================"
echo

# Verificar si Docker está ejecutándose
if ! docker version >/dev/null 2>&1; then
    echo "ERROR: Docker no está ejecutándose o no está instalado."
    exit 1
fi

echo "Deteniendo servicios de Aula Virtual..."
echo

# Detener y remover contenedores
if docker-compose down; then
    echo
    echo "========================================"
    echo "    SERVICIOS DETENIDOS CORRECTAMENTE"
    echo "========================================"
    echo
    echo "Los datos se mantienen en los volúmenes de Docker."
    echo "Para eliminar también los volúmenes: docker-compose down -v"
    echo
else
    echo
    echo "ERROR: Falló al detener los servicios."
    echo "Revisa los logs con: docker-compose logs"
    exit 1
fi

echo "Servicios detenidos exitosamente."