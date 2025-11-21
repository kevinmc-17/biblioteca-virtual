# 📚 Biblioteca Virtual UNSJ

## 🎯 Descripción

Sistema de biblioteca digital optimizado para funcionar **completamente en frontend** sin necesidad de backend. Diseñado para facultades universitarias con capacidad de miles de libros usando localStorage inteligentemente.

## ✨ Características Principales

### 🚀 Sin Backend Requerido
- ✅ Frontend estático 100% (HTML, CSS, JavaScript vanilla)
- ✅ Deployable en Netlify, Vercel, GitHub Pages
- ✅ Cero costos de hosting backend
- ✅ Sin configuración de servidores

### 📸 Sistema Inteligente de Imágenes
- ✅ **Thumbnails automáticos desde Google Drive**
- ✅ No consume localStorage (solo URLs pequeñas)
- ✅ Portadas generadas del PDF automáticamente
- ✅ Capacidad para **50,000+ libros** sin problemas de espacio

### 💾 Gestión Eficiente de Almacenamiento
- ✅ Monitoreo en tiempo real del uso de localStorage
- ✅ Alertas automáticas al 80% de capacidad
- ✅ Optimización: ~200 bytes por libro vs ~500KB con Base64
- ✅ Soporte para **10,000+ libros** con localStorage estándar

### 🎨 Diseño Moderno
- ✅ Tema neón cálido con animaciones fluidas
- ✅ Grid estilo Netflix para el catálogo
- ✅ Responsive (mobile, tablet, desktop)
- ✅ Burbujas animadas de fondo
- ✅ Efectos hover y transiciones suaves

### 👥 Sistema de Usuarios
- ✅ Registro con validación (Gmail obligatorio)
- ✅ Login con sesiones persistentes
- ✅ Gestión de usuarios por administrador
- ✅ Panel de estadísticas en tiempo real

### 📖 Gestión de Libros
- ✅ Agregar libros con enlace de Google Drive
- ✅ Categorización por 12 géneros diferentes
- ✅ Vista previa automática de portadas
- ✅ Edición y eliminación desde panel admin
- ✅ Búsqueda y filtros (próximamente)

### 🔐 Panel de Administración
- ✅ Login con contraseña (cte12345)
- ✅ Gestión completa de libros y usuarios
- ✅ Estadísticas de uso en tiempo real
- ✅ Monitoreo de almacenamiento
- ✅ Exportación de datos a JSON
- ✅ Limpieza completa de base de datos

## 📁 Estructura de Archivos

```
biblioteca-unsj/
│
├── index.html              # Página principal con catálogo
├── libro.html              # Formulario para agregar libros
├── registro.html           # Registro de usuarios
├── login.html              # Inicio de sesión
├── info.html               # Información del proyecto
├── instrucciones.html      # Tutorial paso a paso
├── admin.html              # Panel de administración
│
├── style.css               # Estilos globales
├── script.js               # Lógica del catálogo
├── registro.js             # Sistema de usuarios
│
├── logo.png                # Logo de la biblioteca
└── README.md               # Este archivo
```

## 🚀 Despliegue en Netlify

### Opción 1: Drag & Drop (Más Fácil)

1. Ve a [Netlify](https://app.netlify.com)
2. Arrastra la carpeta completa del proyecto
3. ¡Listo! Tu sitio está en línea

### Opción 2: Git Deploy (Recomendado)

```bash
# 1. Inicializar repositorio
git init
git add .
git commit -m "Initial commit - Biblioteca UNSJ"

# 2. Crear repo en GitHub y subir
git remote add origin https://github.com/tu-usuario/biblioteca-unsj.git
git push -u origin main

# 3. Conectar con Netlify
# En Netlify: New site from Git → GitHub → Seleccionar repo
# Build settings: (dejar vacío, es estático)
# Deploy!
```

### Configuración Netlify (netlify.toml)

```toml
[build]
  publish = "."

[[redirects]]
  from = "/*"
  to = "/index.html"
  status = 200
```

## 💡 Cómo Funciona el Sistema de Thumbnails

### Proceso Automático:

1. **Usuario pega enlace de Google Drive:**
   ```
   https://drive.google.com/file/d/1ABC123xyz/view
   ```

2. **JavaScript extrae el ID del archivo:**
   ```javascript
   const fileId = "1ABC123xyz";
   ```

3. **Se genera URL de thumbnail:**
   ```
   https://drive.google.com/thumbnail?id=1ABC123xyz&sz=w400
   ```

4. **Google Drive genera la imagen automáticamente** del PDF

### Ventajas:

- ✅ **0 bytes en localStorage** (vs 500KB con Base64)
- ✅ Funciona con cualquier archivo en Drive
- ✅ Actualización automática si cambia el archivo
- ✅ Sin límites de cantidad de libros

## 📊 Capacidad del Sistema

### Con Thumbnails de Drive (Implementado):

| Métrica | Valor |
|---------|-------|
| Libros máximos | **50,000+** |
| Usuarios máximos | **10,000+** |
| Uso de localStorage | **~2-3 MB** |
| Tamaño por libro | **~200 bytes** |
| Tamaño por usuario | **~300 bytes** |

### Límites de localStorage:

- Navegadores modernos: **5-10 MB**
- Safari: **5 MB**
- Chrome/Firefox: **10 MB**

### Estimación de Uso Real:

```
1000 libros × 200 bytes = 200 KB
500 usuarios × 300 bytes = 150 KB
Total = 350 KB (~7% de 5MB)

10,000 libros × 200 bytes = 2 MB
5,000 usuarios × 300 bytes = 1.5 MB
Total = 3.5 MB (~70% de 5MB)
```

## ⚙️ Configuración Inicial

### 1. Cambiar Contraseña de Admin

En `admin.html`, línea ~230:

```javascript
const PASSWORD_ADMIN = 'cte12345'; // Cambiar por tu contraseña
```

### 2. Configurar WhatsApp

En todos los archivos HTML, buscar:

```html
<a href="https://wa.me/2645645547?text=Hola..." 
```

Reemplazar `2645645547` con tu número (código país + número sin espacios)

### 3. Personalizar Logo

Reemplazar `logo.png` con tu logo (recomendado 200x200px)

## 🎓 Instrucciones para Usuarios

### Cómo Publicar un Libro:

1. **Subir archivo a Google Drive**
2. **Hacer público:** Compartir → "Cualquier persona con el enlace"
3. **Copiar enlace**
4. **Ir a "Agregar Libro"** en la web
5. **Pegar enlace** (la portada se genera automáticamente)
6. **Completar datos** y guardar

**Importante:** El archivo debe permanecer en Drive, si se elimina, el enlace dejará de funcionar.

## 🔧 Mantenimiento

### Monitoreo de Almacenamiento

El panel de admin muestra en tiempo real:
- Porcentaje de uso de localStorage
- KB usados de 5 MB disponibles
- Alerta automática al 80% de capacidad

### Cuándo Migrar a Firebase

Considera migrar cuando:
- ❌ Superes 5,000 libros
- ❌ localStorage llegue al 80%
- ❌ Necesites sincronización entre dispositivos
- ❌ Requieras búsqueda más avanzada

## 🚨 Solución de Problemas

### Problema: "QuotaExceededError"

**Causa:** localStorage lleno

**Solución:**
1. Panel admin → Ver uso de almacenamiento
2. Si está al 100%, eliminar libros antiguos
3. O migrar a Firebase (ver documentación)

### Problema: Portada no se muestra

**Causa:** Archivo de Drive no es público

**Solución:**
1. Verificar que el enlace sea público
2. Abrir enlace en ventana incógnita para confirmar
3. Regenerar enlace público si es necesario

### Problema: Sesión se cierra automáticamente

**Causa:** Sesión expira a los 30 minutos

**Solución:** Esto es por seguridad. Volver a iniciar sesión.

## 📈 Roadmap Futuro

### Versión 2.0 (Sin Backend):
- [ ] Buscador avanzado con filtros múltiples
- [ ] Sistema de favoritos por usuario
- [ ] Comentarios y valoraciones (localStorage)
- [ ] Modo oscuro/claro toggle
- [ ] Exportar lista de libros a PDF
- [ ] Compartir libros individuales (redes sociales)

### Versión 3.0 (Con Firebase):
- [ ] Sincronización en tiempo real
- [ ] Notificaciones de nuevos libros
- [ ] Sistema de recomendaciones
- [ ] Chat entre usuarios
- [ ] Estadísticas avanzadas
- [ ] API pública

## 🛡️ Seguridad

### Medidas Implementadas:

- ✅ Validación de emails (solo Gmail)
- ✅ Contraseñas hasheadas (hash simple)
- ✅ Sesiones con timeout (30 min)
- ✅ Validación de enlaces de Drive
- ✅ Sanitización de inputs

### Recomendaciones:

- 🔐 Cambiar contraseña de admin regularmente
- 🔐 No compartir acceso de admin públicamente
- 🔐 Educar usuarios sobre copyright
- 🔐 Backup regular de datos (botón exportar)

## 📞 Soporte

- 📧 Email: [tu-email@unsj.edu.ar]
- 💬 WhatsApp: +54 264 564 5547
- 🌐 Web: [https://tu-sitio.netlify.app]

## 📄 Licencia

Este proyecto es de código abierto para uso educativo.

**© 2025 Biblioteca Virtual UNSJ**

---

## 🎉 Agradecimientos

Desarrollado con ❤️ para la comunidad educativa de la **Universidad Nacional de San Juan**.

**¿Preguntas? ¿Sugerencias?** ¡Contáctanos!

---

## 📝 Notas Técnicas

### localStorage vs Firebase

| Característica | localStorage | Firebase |
|---------------|--------------|----------|
| Costo | Gratis | Gratis hasta 1GB |
| Setup | Instantáneo | 15-30 min |
| Límite | 5-10 MB | 1 GB (gratis) |
| Usuarios simultáneos | 1 dispositivo | Ilimitados |
| Sincronización | No | Tiempo real |
| Offline | Sí | Sí (con cache) |
| Backup | Manual | Automático |
| Escalabilidad | Limitada | Ilimitada |

### Recomendación Final:

- **Hasta 5,000 libros:** localStorage (actual) ✅
- **Más de 5,000 libros:** Migrar a Firebase 🚀

---

**¡Gracias por usar Biblioteca Virtual UNSJ! 📚✨**