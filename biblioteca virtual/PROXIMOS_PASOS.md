# ✅ Próximos Pasos - Después de Crear las Tablas

¡Perfecto! Ya tienes las 3 tablas creadas. Ahora sigamos con la configuración completa.

## 📋 Checklist de Verificación

Primero, verifica que todo esté listo:

- [x] ✅ Tablas creadas en PostgreSQL (usuarios, libros, sesiones)
- [ ] ⏳ Aplicación desplegada en Railway
- [ ] ⏳ Variables de entorno configuradas
- [ ] ⏳ API funcionando
- [ ] ⏳ Frontend accesible

---

## 🚀 Paso 1: Verificar que la Aplicación esté Desplegada

### Opción A: Si ya desplegaste la aplicación

1. **Ve a Railway Dashboard:**
   - https://railway.app
   - Selecciona tu proyecto

2. **Busca tu servicio de aplicación:**
   - Deberías ver un servicio además de PostgreSQL
   - Puede llamarse "Web Service" o similar

3. **Verifica que esté activo:**
   - Debe estar en estado "Active" o "Running"
   - Si está en "Building", espera a que termine

4. **Obtén la URL de tu aplicación:**
   - En la pestaña "Settings" → "Networking"
   - O en la pestaña principal verás una URL como: `tu-proyecto.railway.app`

### Opción B: Si NO has desplegado la aplicación aún

Necesitas desplegar tu código PHP. Tienes dos opciones:

#### Opción B1: Desde GitHub (Recomendado)

1. **Sube tu código a GitHub:**
   ```bash
   # Si no tienes git inicializado
   cd "/home/black_king/Escritorio/proyectos/biblioteca virtual"
   git init
   git add .
   git commit -m "Initial commit - Biblioteca Virtual con PostgreSQL"
   
   # Crea un repositorio en GitHub y luego:
   git remote add origin https://github.com/tu-usuario/tu-repo.git
   git push -u origin main
   ```

2. **Conecta GitHub a Railway:**
   - En Railway Dashboard → "New Project"
   - Selecciona "Deploy from GitHub repo"
   - Elige tu repositorio
   - Railway detectará automáticamente PHP y desplegará

#### Opción B2: Desde Railway CLI

```bash
# Instalar Railway CLI (si no lo tienes)
sudo apt install -y nodejs npm
sudo npm install -y @railway/cli

# Iniciar sesión
railway login

# En la carpeta de tu proyecto
cd "/home/black_king/Escritorio/proyectos/biblioteca virtual"
railway init
railway up
```

---

## ⚙️ Paso 2: Verificar Variables de Entorno

Railway debería configurar automáticamente `DATABASE_URL`, pero verifica:

1. **En Railway Dashboard:**
   - Ve a tu servicio de aplicación (no PostgreSQL)
   - Pestaña "Variables"
   - Debe existir `DATABASE_URL` con el valor de tu PostgreSQL

2. **Si no existe, agrégala:**
   - Haz clic en "New Variable"
   - Nombre: `DATABASE_URL`
   - Valor: Copia el `DATABASE_URL` de tu servicio PostgreSQL
   - Guarda

**Nota:** El código ya está configurado para leer `DATABASE_URL` automáticamente, así que no necesitas hacer nada más.

---

## 🧪 Paso 3: Probar la API

Una vez desplegada la aplicación, prueba los endpoints:

### Desde el navegador:

1. **Probar obtener libros:**
   ```
   https://tu-proyecto.railway.app/api/libros.php
   ```
   Deberías ver un JSON como:
   ```json
   {
     "success": true,
     "libros": []
   }
   ```
   (Estará vacío porque no hay libros aún, pero eso es normal)

2. **Probar obtener usuarios:**
   ```
   https://tu-proyecto.railway.app/api/usuarios.php
   ```

### Desde la terminal (curl):

```bash
# Probar API de libros
curl https://tu-proyecto.railway.app/api/libros.php

# Probar API de usuarios
curl https://tu-proyecto.railway.app/api/usuarios.php
```

### Si hay errores:

- **Error 500:** Revisa los logs en Railway Dashboard
- **Error de conexión:** Verifica que `DATABASE_URL` esté configurada
- **404 Not Found:** Verifica que la ruta sea correcta

---

## 🌐 Paso 4: Probar el Frontend

1. **Abre tu aplicación en el navegador:**
   ```
   https://tu-proyecto.railway.app
   ```

2. **Prueba las funcionalidades:**
   - ✅ Ver la página principal
   - ✅ Ir a "Agregar Libro" (`libro.html`)
   - ✅ Intentar agregar un libro de prueba
   - ✅ Verificar que se guarde en la base de datos

3. **Probar registro de usuario:**
   - Ir a `registro.html`
   - Registrar un usuario de prueba
   - Verificar que se guarde en la tabla `usuarios`

---

## 🔍 Paso 5: Verificar que los Datos se Guarden

### Desde Railway Dashboard:

1. **Ve a PostgreSQL → "Data" → "Query"**
2. **Ejecuta estas consultas:**

```sql
-- Ver todos los libros
SELECT * FROM libros;

-- Ver todos los usuarios
SELECT * FROM usuarios;

-- Contar libros
SELECT COUNT(*) FROM libros;

-- Contar usuarios
SELECT COUNT(*) FROM usuarios;
```

### Desde la terminal:

```bash
# Conectar a PostgreSQL (usa tu DATABASE_URL pública)
psql "TU_DATABASE_URL_PUBLICA" -c "SELECT * FROM libros;"
psql "TU_DATABASE_URL_PUBLICA" -c "SELECT * FROM usuarios;"
```

---

## 🐛 Solución de Problemas Comunes

### Problema: La aplicación no responde

**Solución:**
1. Revisa los logs en Railway Dashboard → Deployments → Logs
2. Verifica que el servicio esté "Active"
3. Verifica que el puerto esté configurado correctamente (Railway usa `$PORT`)

### Problema: Error "Database connection failed"

**Solución:**
1. Verifica que `DATABASE_URL` esté en las variables de entorno
2. Verifica que el servicio PostgreSQL esté activo
3. Verifica que las tablas existan (ya lo hiciste ✅)

### Problema: Error 404 en las rutas

**Solución:**
1. Verifica que los archivos estén en la raíz del proyecto
2. Verifica que la estructura de carpetas sea correcta:
   ```
   biblioteca virtual/
   ├── api/
   │   ├── config.php
   │   ├── libros.php
   │   ├── usuarios.php
   │   └── auth.php
   ├── index.html
   ├── libro.html
   └── ...
   ```

### Problema: CORS errors en el navegador

**Solución:**
- El código ya tiene headers CORS configurados en `config.php`
- Si persiste, verifica que `Access-Control-Allow-Origin: *` esté presente

---

## 📊 Verificar Logs en Railway

Para ver qué está pasando:

1. **En Railway Dashboard:**
   - Ve a tu servicio de aplicación
   - Pestaña "Deployments"
   - Haz clic en el último deployment
   - Pestaña "Logs"
   - Verás todos los mensajes y errores

2. **Desde terminal (Railway CLI):**
   ```bash
   railway logs
   ```

---

## ✅ Checklist Final

Antes de considerar todo listo:

- [ ] Aplicación desplegada y activa en Railway
- [ ] URL de la aplicación funciona (puedes abrirla en el navegador)
- [ ] API responde correctamente (`/api/libros.php` devuelve JSON)
- [ ] `DATABASE_URL` está configurada en variables de entorno
- [ ] Puedes agregar un libro desde `libro.html`
- [ ] Puedes registrar un usuario desde `registro.html`
- [ ] Los datos se guardan en PostgreSQL (verificable con consultas SQL)
- [ ] No hay errores en los logs

---

## 🎯 Resumen de lo que Sigue

1. **Desplegar la aplicación** (si no lo has hecho)
2. **Verificar que la API funcione** (probar endpoints)
3. **Probar el frontend** (agregar libro, registrar usuario)
4. **Verificar que los datos se guarden** (consultar PostgreSQL)

---

## 🆘 Si Necesitas Ayuda

Dime en qué paso estás y qué error ves, y te ayudo a solucionarlo.

**Ejemplos:**
- "No sé cómo desplegar la aplicación"
- "La API da error 500"
- "No puedo agregar libros"
- "Los datos no se guardan"

¡Vamos paso a paso! 😊

