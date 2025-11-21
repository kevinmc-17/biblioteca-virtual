# 🔧 Solución: Error de Conexión a Railway

## ❌ El Problema

Estás usando la URL **interna** de Railway:
```
postgres.railway.internal
```

Esta URL **solo funciona dentro de Railway**, no desde tu computadora.

## ✅ La Solución

Necesitas la URL **pública** de Railway. Hay dos formas de obtenerla:

---

## 🎯 Método 1: Obtener la URL Pública desde Railway Dashboard

### Paso a Paso:

1. **Abre Railway en tu navegador:**
   - Ve a https://railway.app
   - Inicia sesión

2. **Ve a tu servicio PostgreSQL:**
   - Haz clic en el servicio PostgreSQL de tu proyecto

3. **Busca la URL pública:**
   - Ve a la pestaña **"Connect"** o **"Connection"** o **"Settings"**
   - Busca una sección que diga **"Public Network"** o **"Public URL"**
   - O busca **"Connection String"** o **"Public Connection String"**

4. **La URL pública se ve así:**
   ```
   postgresql://postgres:contraseña@containers-us-west-123.railway.app:5432/railway
   ```
   
   Nota: En lugar de `postgres.railway.internal`, verás algo como:
   - `containers-us-west-xxx.railway.app`
   - `containers-us-east-xxx.railway.app`
   - O similar con un dominio `.railway.app`

5. **Copia esa URL completa**

6. **Úsala en tu comando:**
   ```bash
   psql "postgresql://postgres:contraseña@containers-us-west-123.railway.app:5432/railway" -f database.sql
   ```

---

## 🎯 Método 2: Usar Railway CLI (Más Fácil)

### Instalar Railway CLI:

```bash
# Instalar Node.js si no lo tienes
sudo apt update
sudo apt install -y nodejs npm

# Instalar Railway CLI
sudo npm install -g @railway/cli
```

### Obtener la URL correcta:

```bash
# Iniciar sesión en Railway
railway login

# Conectar a tu proyecto (selecciona el proyecto cuando te pregunte)
railway link

# Ver las variables de entorno (busca DATABASE_URL con URL pública)
railway variables

# O ejecutar directamente el script SQL
railway connect postgres
# Cuando se abra psql, ejecuta:
\i database.sql
```

---

## 🎯 Método 3: Desde el Navegador (MÁS FÁCIL - Recomendado)

**No necesitas la URL pública, puedes ejecutar el SQL directamente desde Railway:**

1. **Abre Railway en tu navegador:**
   - https://railway.app

2. **Ve a tu servicio PostgreSQL:**
   - Haz clic en el servicio PostgreSQL

3. **Abre el editor SQL:**
   - Pestaña **"Data"** o **"Query"** o **"SQL"**

4. **Copia y pega el contenido de `database.sql`:**
   - Abre `database.sql` en tu editor
   - Selecciona TODO (Ctrl+A)
   - Copia (Ctrl+C)
   - Pégalo en el editor de Railway (Ctrl+V)

5. **Ejecuta:**
   - Haz clic en **"Run"** o presiona **F5**

**¡Listo! No necesitas usar la terminal para nada.**

---

## 🔍 Cómo Identificar la URL Correcta

### ❌ URL Interna (NO funciona desde tu PC):
```
postgres.railway.internal
```

### ✅ URL Pública (SÍ funciona desde tu PC):
```
containers-us-west-xxx.railway.app
containers-us-east-xxx.railway.app
*.railway.app
```

---

## 📝 Ejemplo Completo

### Si tienes la URL pública correcta:

```bash
# Tu comando debería verse así:
psql "postgresql://postgres:tReBOVKmrfuRmCQNVpLQZhQkESZMXzut@containers-us-west-123.railway.app:5432/railway" -f database.sql
```

Nota: Reemplaza `containers-us-west-123.railway.app` con la URL pública real que encuentres en Railway.

---

## 🆘 Si No Encuentras la URL Pública

### Opción A: Habilitar conexión pública en Railway

1. Ve a tu servicio PostgreSQL en Railway
2. Busca **"Settings"** o **"Networking"**
3. Busca una opción que diga **"Public Network"** o **"Public Access"**
4. Actívala si está desactivada
5. Railway te dará una nueva URL pública

### Opción B: Usar el método del navegador

**Es más fácil y no necesitas la URL pública:**
- Simplemente usa el editor SQL de Railway Dashboard
- No necesitas instalar nada ni usar la terminal

---

## ✅ Resumen

**Problema:** Estás usando `postgres.railway.internal` (URL interna)

**Solución 1:** Obtén la URL pública desde Railway Dashboard (pestaña "Connect" o "Settings")

**Solución 2 (Más fácil):** Usa el editor SQL de Railway Dashboard directamente, no necesitas la terminal

---

¿Necesitas ayuda para encontrar la URL pública en Railway? Dime y te guío paso a paso.

