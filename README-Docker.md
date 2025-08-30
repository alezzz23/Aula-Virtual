# 🐳 Aula Virtual - Configuración Docker

## 📋 Descripción

Esta documentación describe cómo ejecutar **Aula Virtual** en un entorno completamente contenedorizado usando Docker. La configuración incluye todos los servicios necesarios: aplicación web PHP, base de datos MySQL, phpMyAdmin y Redis para cache.

## 🏗️ Arquitectura

La aplicación se ejecuta en los siguientes contenedores:

- **web**: Aplicación PHP 8.0 con Apache
- **database**: MySQL 8.0 con configuración optimizada
- **phpmyadmin**: Interfaz web para administración de BD
- **redis**: Cache en memoria para mejorar rendimiento

## 📋 Requisitos Previos

### Software Necesario
- [Docker](https://www.docker.com/get-started) (versión 20.10 o superior)
- [Docker Compose](https://docs.docker.com/compose/install/) (versión 2.0 o superior)
- Git (para clonar el repositorio)

### Recursos del Sistema
- **RAM**: Mínimo 4GB, recomendado 8GB
- **Almacenamiento**: Mínimo 2GB de espacio libre
- **CPU**: 2 núcleos recomendados

### Verificar Instalación
```bash
# Verificar Docker
docker --version
docker-compose --version

# Verificar que Docker esté ejecutándose
docker ps
```

## 🚀 Instalación y Configuración

### 1. Clonar el Repositorio
```bash
git clone https://github.com/maxondmdo/Aula-Virtual.git
cd Aula-Virtual
```

### 2. Configurar Variables de Entorno
```bash
# Copiar archivo de ejemplo
cp .env.example .env

# Editar configuraciones (opcional)
nano .env  # Linux/Mac
notepad .env  # Windows
```

### 3. Configuraciones Importantes en .env
```env
# Cambiar contraseñas por seguridad
DB_PASSWORD=tu_password_seguro_aqui
MYSQL_ROOT_PASSWORD=tu_password_seguro_aqui

# Configurar email (opcional)
MAIL_HOST=smtp.gmail.com
MAIL_USERNAME=tu_email@gmail.com
MAIL_PASSWORD=tu_password_de_aplicacion
```

## 🎯 Ejecución

### Opción 1: Scripts Automatizados (Recomendado)

#### Windows
```cmd
# Iniciar servicios
docker-start.bat

# Detener servicios
docker-stop.bat
```

#### Linux/Mac
```bash
# Dar permisos de ejecución
chmod +x docker-start.sh docker-stop.sh

# Iniciar servicios
./docker-start.sh

# Detener servicios
./docker-stop.sh
```

### Opción 2: Comandos Docker Compose

```bash
# Construir e iniciar todos los servicios
docker-compose up -d --build

# Ver logs en tiempo real
docker-compose logs -f

# Ver logs de un servicio específico
docker-compose logs -f web

# Detener servicios
docker-compose down

# Detener y eliminar volúmenes (¡CUIDADO: elimina datos!)
docker-compose down -v
```

## 🌐 Acceso a los Servicios

Una vez iniciados los contenedores:

| Servicio | URL | Descripción |
|----------|-----|-------------|
| **Aula Virtual** | http://localhost:8080 | Aplicación principal |
| **phpMyAdmin** | http://localhost:8081 | Administración de BD |
| **MySQL** | localhost:3306 | Base de datos (acceso directo) |
| **Redis** | localhost:6379 | Cache (acceso directo) |

### Credenciales por Defecto
- **MySQL Root**: `root` / `aulavirtual123`
- **phpMyAdmin**: `root` / `aulavirtual123`

## 📊 Monitoreo y Logs

### Ver Estado de Contenedores
```bash
# Listar contenedores activos
docker ps

# Ver uso de recursos
docker stats

# Verificar salud de servicios
docker-compose ps
```

### Acceder a Logs
```bash
# Logs de todos los servicios
docker-compose logs

# Logs en tiempo real
docker-compose logs -f

# Logs de un servicio específico
docker-compose logs web
docker-compose logs database
```

### Ejecutar Comandos en Contenedores
```bash
# Acceder al contenedor web
docker-compose exec web bash

# Acceder a MySQL
docker-compose exec database mysql -u root -p

# Ver archivos de configuración
docker-compose exec web cat /usr/local/etc/php/conf.d/custom.ini
```

## 🔧 Mantenimiento

### Backup de Base de Datos
```bash
# Crear backup
docker-compose exec database mysqldump -u root -p aula_virtual > backup_$(date +%Y%m%d_%H%M%S).sql

# Restaurar backup
docker-compose exec -T database mysql -u root -p aula_virtual < backup_file.sql
```

### Actualizar Aplicación
```bash
# Detener servicios
docker-compose down

# Actualizar código
git pull origin main

# Reconstruir e iniciar
docker-compose up -d --build
```

### Limpiar Sistema
```bash
# Eliminar contenedores detenidos
docker container prune

# Eliminar imágenes no utilizadas
docker image prune

# Eliminar volúmenes no utilizados
docker volume prune

# Limpieza completa del sistema
docker system prune -a
```

## 🔒 Seguridad

### Configuraciones de Producción
1. **Cambiar contraseñas por defecto**
2. **Configurar HTTPS** (usar reverse proxy como Nginx)
3. **Limitar acceso a puertos** (usar firewall)
4. **Actualizar regularmente** las imágenes base

### Variables de Entorno Sensibles
```bash
# Nunca commitear el archivo .env
echo ".env" >> .gitignore

# Usar secretos de Docker en producción
docker secret create db_password password.txt
```

## 🚨 Solución de Problemas

### Problemas Comunes

#### Puerto ya en uso
```bash
# Error: port is already allocated
# Cambiar puertos en docker-compose.yml o detener servicio conflictivo
netstat -tulpn | grep :8080
```

#### Problemas de permisos
```bash
# Arreglar permisos de archivos
docker-compose exec web chown -R www-data:www-data /var/www/html
docker-compose exec web chmod -R 755 /var/www/html
```

#### Base de datos no conecta
```bash
# Verificar estado de la BD
docker-compose logs database

# Verificar conectividad
docker-compose exec web ping database
```

#### Contenedor no inicia
```bash
# Ver logs detallados
docker-compose logs [servicio]

# Verificar configuración
docker-compose config
```

### Comandos de Diagnóstico
```bash
# Información del sistema Docker
docker info

# Verificar recursos disponibles
docker system df

# Inspeccionar contenedor
docker inspect aula_virtual_web

# Verificar redes
docker network ls
docker network inspect aula_virtual_net
```

## 📈 Optimización

### Configuración de Producción
1. **Usar multi-stage builds** para imágenes más pequeñas
2. **Configurar límites de recursos**
3. **Implementar health checks**
4. **Usar cache de Docker** para builds más rápidos

### Monitoreo Avanzado
```bash
# Instalar herramientas de monitoreo
docker run -d --name portainer -p 9000:9000 -v /var/run/docker.sock:/var/run/docker.sock portainer/portainer-ce
```

## 🤝 Contribución

Para contribuir al proyecto:
1. Fork el repositorio
2. Crear rama feature (`git checkout -b feature/nueva-funcionalidad`)
3. Commit cambios (`git commit -am 'Agregar nueva funcionalidad'`)
4. Push a la rama (`git push origin feature/nueva-funcionalidad`)
5. Crear Pull Request

## 📞 Soporte

Si encuentras problemas:
1. Revisa esta documentación
2. Busca en [Issues del repositorio](https://github.com/maxondmdo/Aula-Virtual/issues)
3. Crea un nuevo issue con detalles del problema

## 📄 Licencia

Este proyecto está bajo la licencia especificada en el archivo LICENSE del repositorio.

---

**¡Aula Virtual está listo para usar con Docker! 🎉**