# 🚂 Guía de Configuración de Railway

Guía paso a paso para desplegar la Biblioteca Virtual UNSJ en Railway con PostgreSQL.

## 📋 Requisitos Previos

1. Cuenta en [Railway](https://railway.app) (gratis)
2. Repositorio en GitHub (recomendado) o puedes subir directamente
3. PHP 7.4+ con extensión `pgsql` (Railway lo maneja automáticamente)

## 🚀 Paso 1: Crear Proyecto en Railway

### Opción A: Desde GitHub (Recomendado)

1. **Conectar GitHub:**
   - Ve a [railway.app](https://railway.app)
   - Inicia sesión con tu cuenta de GitHub
   - Haz clic en "New Project"
   - Selecciona "Deploy from GitHub repo"
   - Elige tu repositorio `biblioteca-virtual`

### Opción B: Desde Código Local

1. **Instalar Railway CLI:**
   ```bash
   npm i -g @railway/cli
   railway login
   ```

2. **Inicializar proyecto:**
   ```bash
   cd "biblioteca virtual"
   railway init
   railway up
   ```

## 🗄️ Paso 2: Agregar Base de Datos PostgreSQL

1. **En el dashboard de Railway:**
   - Haz clic en "New" → "Database" → "Add PostgreSQL"
   - Railway creará automáticamente una instancia de PostgreSQL

2. **Railway proporcionará automáticamente:**
   - Variable de entorno `DATABASE_URL`
   - Credenciales de conexión
   - URL de conexión

3. **Verificar la conexión:**
   - Ve a la pestaña "Variables" de tu servicio PostgreSQL
   - Copia el valor de `DATABASE_URL` (formato: `postgresql://user:pass@host:port/db`)

## 📝 Paso 3: Ejecutar Script SQL

### Opción A: Desde Railway Dashboard (Más Fácil)

1. **Abrir PostgreSQL:**
   - En Railway, ve a tu servicio PostgreSQL
   - Haz clic en la pestaña "Data"
   - Haz clic en "Query" o "Connect"

2. **Ejecutar el script:**
   - Abre el archivo `database.sql` de tu proyecto
   - Copia todo el contenido
   - Pégalo en el editor de consultas de Railway
   - Ejecuta el script (botón "Run" o F5)

### Opción B: Desde Terminal (CLI)

```bash
# Conectar usando Railway CLI
railway connect postgres

# O usando psql directamente con DATABASE_URL
psql $DATABASE_URL < database.sql
```

### Opción C: Desde psql Local

```bash
# Obtener DATABASE_URL desde Railway
railway variables

# Conectar y ejecutar
psql "postgresql://user:pass@host:port/db" < database.sql
```

## ⚙️ Paso 4: Configurar Variables de Entorno

### Variables Automáticas (No necesitas configurarlas)

Railway proporciona automáticamente:
- ✅ `DATABASE_URL` - Conexión completa a PostgreSQL
- ✅ `PORT` - Puerto para el servidor web
- ✅ `RAILWAY_ENVIRONMENT` - Entorno (production/development)

### Variables Opcionales (Si las necesitas)

En el dashboard de Railway, ve a tu servicio de aplicación → "Variables" y agrega:

```env
# Solo si necesitas sobrescribir la configuración
ADMIN_PASSWORD=cte12345
```

**Nota:** El código ya está configurado para leer `DATABASE_URL` automáticamente, no necesitas configurar nada más.

## 🔧 Paso 5: Configurar el Build

Railway detectará automáticamente PHP gracias a los archivos de configuración:

- ✅ `nixpacks.toml` - Configuración de build
- ✅ `Procfile` - Comando de inicio
- ✅ `railway.json` - Configuración general

### Verificar Build Settings

1. Ve a tu servicio de aplicación en Railway
2. Pestaña "Settings" → "Build"
3. Debería mostrar:
   - **Builder:** Nixpacks
   - **Start Command:** `php -S 0.0.0.0:$PORT -t .`

## 🌐 Paso 6: Configurar Dominio (Opcional)

1. **Dominio de Railway (Gratis):**
   - Ve a "Settings" → "Networking"
   - Railway proporciona un dominio automático: `tu-proyecto.railway.app`
   - Puedes generar un dominio personalizado

2. **Dominio Personalizado:**
   - En "Settings" → "Networking"
   - Haz clic en "Custom Domain"
   - Agrega tu dominio
   - Configura los registros DNS según las instrucciones

## ✅ Paso 7: Verificar el Despliegue

1. **Revisar Logs:**
   - Ve a la pestaña "Deployments"
   - Haz clic en el último deployment
   - Revisa los logs para verificar que no hay errores

2. **Probar la API:**
   ```bash
   # Reemplaza con tu URL de Railway
   curl https://tu-proyecto.railway.app/api/libros.php
   ```

3. **Probar desde el navegador:**
   - Abre `https://tu-proyecto.railway.app`
   - Deberías ver la página principal
   - Prueba agregar un libro desde `libro.html`

## 🔍 Solución de Problemas

### Error: "ext-pgsql is missing"

**Solución:** Railway debería instalar automáticamente la extensión. Si no:

1. Crea un archivo `composer.json`:
```json
{
  "require": {
    "ext-pgsql": "*"
  }
}
```

2. O agrega en `nixpacks.toml`:
```toml
[phases.setup]
nixPkgs = ["php82", "php82Packages.pgsql"]
```

### Error: "Connection refused" o "Database connection failed"

**Verificar:**
1. ¿El servicio PostgreSQL está corriendo? (debe estar "Active")
2. ¿La variable `DATABASE_URL` está configurada? (debe estar en Variables)
3. ¿Las tablas fueron creadas? (ejecuta `database.sql`)

**Debug:**
```bash
# Ver variables de entorno
railway variables

# Ver logs de la aplicación
railway logs
```

### Error: "Port already in use"

Railway maneja el puerto automáticamente con `$PORT`. Asegúrate de que tu código use:
```php
php -S 0.0.0.0:$PORT
```

### La aplicación no inicia

**Verificar:**
1. Revisa los logs en Railway Dashboard
2. Verifica que el archivo `index.html` esté en la raíz
3. Verifica que el comando de inicio sea correcto

## 📊 Monitoreo y Logs

### Ver Logs en Tiempo Real

```bash
railway logs
```

O desde el dashboard:
- Ve a "Deployments"
- Haz clic en un deployment
- Pestaña "Logs"

### Métricas

Railway proporciona métricas básicas:
- CPU usage
- Memory usage
- Network traffic
- Request count

## 🔄 Actualizar la Aplicación

### Si usas GitHub:

1. Haz commit y push a tu repositorio
2. Railway detectará automáticamente los cambios
3. Desplegará una nueva versión automáticamente

### Si usas Railway CLI:

```bash
git add .
git commit -m "Update"
railway up
```

## 💰 Costos

### Plan Gratuito de Railway:
- ✅ $5 de crédito gratis al mes
- ✅ Suficiente para proyectos pequeños/medianos
- ✅ PostgreSQL incluido
- ✅ Deploy automático desde GitHub

### Límites del Plan Gratuito:
- 500 horas de ejecución al mes
- 5 GB de ancho de banda
- 1 GB de almacenamiento de base de datos

## 📚 Recursos Adicionales

- [Documentación de Railway](https://docs.railway.app)
- [Railway Discord](https://discord.gg/railway)
- [Ejemplos de PHP en Railway](https://docs.railway.app/examples/php)

## 🎯 Checklist Final

Antes de considerar el despliegue completo:

- [ ] Proyecto creado en Railway
- [ ] Servicio PostgreSQL agregado y activo
- [ ] Script `database.sql` ejecutado correctamente
- [ ] Variables de entorno configuradas (automático con DATABASE_URL)
- [ ] Aplicación desplegada sin errores
- [ ] Logs sin errores críticos
- [ ] API respondiendo correctamente (`/api/libros.php`)
- [ ] Frontend accesible y funcional
- [ ] Prueba de agregar libro funciona
- [ ] Prueba de registro de usuario funciona

## 🆘 Soporte

Si tienes problemas:
1. Revisa los logs en Railway Dashboard
2. Verifica que todas las tablas existan en PostgreSQL
3. Prueba la conexión a la base de datos localmente
4. Consulta la [documentación de Railway](https://docs.railway.app)

¡Listo! Tu biblioteca virtual debería estar funcionando en Railway. 🎉

