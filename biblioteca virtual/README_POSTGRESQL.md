# Biblioteca Virtual UNSJ - Configuración PostgreSQL en Railway

Este proyecto ha sido migrado a PostgreSQL y está configurado para funcionar en Railway.

## Requisitos

- PHP 7.4 o superior con extensión `pgsql` (PDO_PGSQL)
- PostgreSQL 12 o superior
- Cuenta en Railway (gratis disponible)

## Instalación en Railway

### 1. Crear el proyecto en Railway

1. Ve a [Railway](https://railway.app) y crea una cuenta
2. Crea un nuevo proyecto
3. Agrega un servicio PostgreSQL:
   - Haz clic en "New" → "Database" → "Add PostgreSQL"
   - Railway creará automáticamente la base de datos y proporcionará `DATABASE_URL`

### 2. Configurar las variables de entorno

Railway proporciona automáticamente `DATABASE_URL` cuando agregas PostgreSQL. El código está configurado para usar esta variable automáticamente.

Si necesitas configurar variables manualmente:
- Ve a tu servicio PostgreSQL en Railway
- Copia la `DATABASE_URL` o las credenciales individuales
- En tu servicio de aplicación, agrega las variables de entorno si es necesario

### 3. Ejecutar el script SQL

1. Ve a la pestaña "Data" de tu servicio PostgreSQL en Railway
2. Haz clic en "Query" o usa el cliente PostgreSQL
3. Ejecuta el contenido de `database.sql` para crear las tablas

O desde la terminal usando `psql`:

```bash
# Conectar usando DATABASE_URL de Railway
psql $DATABASE_URL < database.sql
```

### 4. Desplegar la aplicación

1. Conecta tu repositorio de GitHub a Railway
2. Railway detectará automáticamente PHP
3. Configura el directorio raíz si es necesario
4. Railway desplegará automáticamente tu aplicación

## Configuración local (desarrollo)

### 1. Instalar PostgreSQL

```bash
# Ubuntu/Debian
sudo apt update
sudo apt install postgresql postgresql-contrib php-pgsql

# macOS (con Homebrew)
brew install postgresql
brew install php
```

### 2. Crear la base de datos local

```bash
# Conectar a PostgreSQL
sudo -u postgres psql

# Crear base de datos y usuario
CREATE DATABASE biblioteca_virtual;
CREATE USER tu_usuario WITH PASSWORD 'tu_contraseña';
GRANT ALL PRIVILEGES ON DATABASE biblioteca_virtual TO tu_usuario;
\q
```

### 3. Ejecutar el script SQL

```bash
psql -U tu_usuario -d biblioteca_virtual -f database.sql
```

### 4. Configurar variables de entorno

Crea un archivo `.env` basado en `.env.example`:

```bash
cp .env.example .env
# Edita .env con tus credenciales locales
```

O configura las variables de entorno directamente:

```bash
export DB_HOST=localhost
export DB_USER=tu_usuario
export DB_PASS=tu_contraseña
export DB_NAME=biblioteca_virtual
```

### 5. Iniciar el servidor

```bash
php -S localhost:8000
```

## Estructura de la API

### Endpoints disponibles:

- **Libros:**
  - `GET api/libros.php` - Obtener todos los libros
  - `GET api/libros.php?id=X` - Obtener un libro específico
  - `POST api/libros.php` - Agregar un libro
  - `PUT api/libros.php` - Actualizar un libro
  - `DELETE api/libros.php?id=X` - Eliminar un libro

- **Usuarios:**
  - `GET api/usuarios.php` - Obtener todos los usuarios
  - `GET api/usuarios.php?id=X` - Obtener un usuario específico
  - `POST api/usuarios.php` - Registrar un usuario
  - `PUT api/usuarios.php` - Actualizar un usuario
  - `DELETE api/usuarios.php?id=X` - Eliminar un usuario

- **Autenticación:**
  - `POST api/auth.php` - Login de usuarios

## Archivos importantes

- `database.sql` - Script para crear las tablas en PostgreSQL
- `api/config.php` - Configuración de conexión PostgreSQL (lee variables de entorno)
- `api/libros.php` - Endpoints para gestión de libros
- `api/usuarios.php` - Endpoints para gestión de usuarios
- `api/auth.php` - Endpoints para autenticación
- `.env.example` - Ejemplo de variables de entorno

## Diferencias con MySQL

### Cambios realizados:

1. **Tipos de datos:**
   - `INT AUTO_INCREMENT` → `SERIAL`
   - `DATETIME` → `TIMESTAMP`
   - `BOOLEAN` funciona igual en ambos

2. **Índices:**
   - Los índices se crean con `CREATE INDEX` separado en PostgreSQL

3. **Conexión:**
   - DSN cambia de `mysql:` a `pgsql:`
   - Soporte para `DATABASE_URL` de Railway

4. **Funciones SQL:**
   - `NOW()` funciona igual en ambos
   - `CURRENT_TIMESTAMP` también funciona

## Notas de seguridad

⚠️ **IMPORTANTE:** Para producción:

1. Usa variables de entorno para credenciales (ya implementado)
2. Railway maneja automáticamente las credenciales de forma segura
3. Implementa HTTPS (Railway lo proporciona automáticamente)
4. Valida y sanitiza todas las entradas (ya implementado con prepared statements)
5. Considera implementar rate limiting
6. Agrega autenticación JWT para sesiones

## Solución de problemas

### Error: "Error de conexión a la base de datos"

- Verifica que PostgreSQL esté corriendo (local)
- Revisa las variables de entorno en Railway
- Asegúrate de que la extensión `pgsql` de PHP esté instalada
- Verifica que la base de datos existe

### Error: "Método no permitido"

- Verifica que estás usando el método HTTP correcto (GET, POST, PUT, DELETE)
- Revisa los headers de la petición

### Los libros no se cargan

- Abre la consola del navegador (F12) y revisa los errores
- Verifica que la ruta `api/libros.php` sea accesible
- Comprueba que hay datos en la tabla `libros`
- Revisa los logs de Railway

### Error: "ext-pgsql is missing"

En Railway, asegúrate de que PHP tenga la extensión pgsql. Puedes crear un archivo `composer.json`:

```json
{
  "require": {
    "ext-pgsql": "*"
  }
}
```

O en el archivo de configuración de Railway, asegúrate de que la extensión esté habilitada.

## Migración desde MySQL

Si tenías datos en MySQL, necesitarás migrarlos:

1. Exporta los datos de MySQL:
```bash
mysqldump -u usuario -p biblioteca_virtual > backup.sql
```

2. Convierte el formato SQL a PostgreSQL (puede requerir ajustes manuales)

3. Importa a PostgreSQL:
```bash
psql -U usuario -d biblioteca_virtual < backup_converted.sql
```

## Soporte

Para más información:
- [Documentación de Railway](https://docs.railway.app)
- [Documentación de PostgreSQL](https://www.postgresql.org/docs/)
- [PDO PostgreSQL](https://www.php.net/manual/es/ref.pdo-pgsql.php)

