// Configuración de la API PHP para reemplazar Firebase
// Base URL de la API (ajusta según tu configuración)
const API_BASE_URL = './api';

// ============================================
// FUNCIONES PARA LIBROS
// ============================================

/**
 * Agregar un nuevo libro
 */
export async function agregarLibro(libro) {
  try {
    const response = await fetch(`${API_BASE_URL}/libros.php`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(libro)
    });
    
    const data = await response.json();
    
    if (data.success) {
      console.log('✅ Libro agregado con ID:', data.id);
      return { success: true, id: data.id };
    } else {
      console.error('❌ Error al agregar libro:', data.error);
      return { success: false, error: data.error };
    }
  } catch (error) {
    console.error('❌ Error al agregar libro:', error);
    return { success: false, error: error.message };
  }
}

/**
 * Obtener todos los libros
 */
export async function obtenerLibros() {
  try {
    const response = await fetch(`${API_BASE_URL}/libros.php`);
    const data = await response.json();
    
    if (data.success) {
      console.log(`📚 ${data.libros.length} libros obtenidos de MySQL`);
      return data.libros;
    } else {
      console.error('❌ Error al obtener libros:', data.error);
      return [];
    }
  } catch (error) {
    console.error('❌ Error al obtener libros:', error);
    return [];
  }
}

/**
 * Actualizar un libro
 */
export async function actualizarLibro(id, datos) {
  try {
    const response = await fetch(`${API_BASE_URL}/libros.php`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ id, ...datos })
    });
    
    const data = await response.json();
    
    if (data.success) {
      console.log('✅ Libro actualizado');
      return { success: true };
    } else {
      console.error('❌ Error al actualizar libro:', data.error);
      return { success: false, error: data.error };
    }
  } catch (error) {
    console.error('❌ Error al actualizar libro:', error);
    return { success: false, error: error.message };
  }
}

/**
 * Eliminar un libro
 */
export async function eliminarLibro(id) {
  try {
    const response = await fetch(`${API_BASE_URL}/libros.php?id=${id}`, {
      method: 'DELETE'
    });
    
    const data = await response.json();
    
    if (data.success) {
      console.log('✅ Libro eliminado');
      return { success: true };
    } else {
      console.error('❌ Error al eliminar libro:', data.error);
      return { success: false, error: data.error };
    }
  } catch (error) {
    console.error('❌ Error al eliminar libro:', error);
    return { success: false, error: error.message };
  }
}

// ============================================
// FUNCIONES PARA USUARIOS
// ============================================

/**
 * Registrar un nuevo usuario
 */
export async function registrarUsuario(datosUsuario) {
  try {
    const response = await fetch(`${API_BASE_URL}/usuarios.php`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        email: datosUsuario.email,
        telefono: datosUsuario.telefono,
        fechaNacimiento: datosUsuario.fechaNacimiento,
        password: datosUsuario.password
      })
    });
    
    const data = await response.json();
    
    if (data.success) {
      console.log('✅ Usuario registrado:', datosUsuario.email);
      return { success: true, id: data.id };
    } else {
      console.error('❌ Error al registrar usuario:', data.error);
      return { success: false, error: data.error };
    }
  } catch (error) {
    console.error('❌ Error al registrar usuario:', error);
    return { success: false, error: error.message };
  }
}

/**
 * Verificar login
 * @param {string} email - Email del usuario
 * @param {string} password - Contraseña sin hash (el servidor la procesará)
 */
export async function verificarLogin(email, password) {
  try {
    const response = await fetch(`${API_BASE_URL}/auth.php`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        action: 'login',
        email: email,
        password: password  // Enviar contraseña sin hash, el servidor la procesará
      })
    });
    
    const data = await response.json();
    
    if (data.success) {
      return {
        success: true,
        usuario: data.usuario
      };
    } else {
      return { success: false, error: data.error };
    }
  } catch (error) {
    console.error('❌ Error al verificar login:', error);
    return { success: false, error: error.message };
  }
}

/**
 * Obtener todos los usuarios
 */
export async function obtenerUsuarios() {
  try {
    const response = await fetch(`${API_BASE_URL}/usuarios.php`);
    const data = await response.json();
    
    if (data.success) {
      console.log(`👥 ${data.usuarios.length} usuarios obtenidos de MySQL`);
      return data.usuarios;
    } else {
      console.error('❌ Error al obtener usuarios:', data.error);
      return [];
    }
  } catch (error) {
    console.error('❌ Error al obtener usuarios:', error);
    return [];
  }
}

/**
 * Eliminar un usuario
 */
export async function eliminarUsuario(id) {
  try {
    const response = await fetch(`${API_BASE_URL}/usuarios.php?id=${id}`, {
      method: 'DELETE'
    });
    
    const data = await response.json();
    
    if (data.success) {
      console.log('✅ Usuario eliminado');
      return { success: true };
    } else {
      console.error('❌ Error al eliminar usuario:', data.error);
      return { success: false, error: data.error };
    }
  } catch (error) {
    console.error('❌ Error al eliminar usuario:', error);
    return { success: false, error: error.message };
  }
}

/**
 * Actualizar un usuario
 */
export async function actualizarUsuario(id, datos) {
  try {
    const response = await fetch(`${API_BASE_URL}/usuarios.php`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ id, ...datos })
    });
    
    const data = await response.json();
    
    if (data.success) {
      console.log('✅ Usuario actualizado');
      return { success: true };
    } else {
      console.error('❌ Error al actualizar usuario:', data.error);
      return { success: false, error: data.error };
    }
  } catch (error) {
    console.error('❌ Error al actualizar usuario:', error);
    return { success: false, error: error.message };
  }
}

// ============================================
// FUNCIONES DE SESIÓN (localStorage)
// ============================================

/**
 * Guardar sesión en localStorage
 */
export function guardarSesion(usuario) {
  try {
    const sesion = {
      id: usuario.id,
      email: usuario.email,
      fechaLogin: new Date().toISOString()
    };
    localStorage.setItem('biblioteca-sesion-actual', JSON.stringify(sesion));
    console.log('✅ Sesión guardada localmente');
    return true;
  } catch (error) {
    console.error('❌ Error al guardar sesión:', error);
    return false;
  }
}

/**
 * Obtener sesión actual
 */
export function obtenerSesionActual() {
  try {
    const sesion = localStorage.getItem('biblioteca-sesion-actual');
    return sesion ? JSON.parse(sesion) : null;
  } catch (error) {
    console.error('❌ Error al obtener sesión:', error);
    return null;
  }
}

/**
 * Cerrar sesión
 */
export function cerrarSesion() {
  try {
    localStorage.removeItem('biblioteca-sesion-actual');
    console.log('✅ Sesión cerrada');
    return true;
  } catch (error) {
    console.error('❌ Error al cerrar sesión:', error);
    return false;
  }
}

