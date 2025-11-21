// Este archivo ahora usa MySQL/PHP en lugar de Firebase
import { registrarUsuario, verificarLogin, obtenerUsuarios, guardarSesion, obtenerSesionActual, cerrarSesion as cerrarSesionAPI } from './api-config.js';

// Función simple de hash para la contraseña
function hashPassword(password) {
  let hash = 0;
  for (let i = 0; i < password.length; i++) {
    const char = password.charCodeAt(i);
    hash = ((hash << 5) - hash) + char;
    hash = hash & hash;
  }
  return hash.toString(36);
}

// Función para validar email de Gmail
function validarEmail(email) {
  const regex = /^[a-zA-Z0-9._-]+@gmail\.com$/;
  return regex.test(email);
}

// Función para validar edad (mayor de 13 años)
function validarEdad(fechaNacimiento) {
  const hoy = new Date();
  const nacimiento = new Date(fechaNacimiento);
  const edad = hoy.getFullYear() - nacimiento.getFullYear();
  const mes = hoy.getMonth() - nacimiento.getMonth();
  
  if (mes < 0 || (mes === 0 && hoy.getDate() < nacimiento.getDate())) {
    return edad - 1 >= 13;
  }
  
  return edad >= 13;
}

// Función para mostrar mensajes
function mostrarMensaje(texto, tipo) {
  const mensajeDiv = document.getElementById('mensaje');
  if (!mensajeDiv) return;
  
  const color = tipo === 'success' ? '#00fff7' : '#ff0055';
  
  mensajeDiv.style.color = color;
  mensajeDiv.style.textShadow = `0 0 10px ${color}`;
  mensajeDiv.style.padding = '15px';
  mensajeDiv.style.marginTop = '15px';
  mensajeDiv.style.border = `2px solid ${color}`;
  mensajeDiv.style.borderRadius = '10px';
  mensajeDiv.style.background = 'rgba(0, 0, 0, 0.8)';
  mensajeDiv.style.animation = 'aparecer 0.3s ease';
  mensajeDiv.textContent = texto;
}

// Base de datos de usuarios con Firebase
document.addEventListener('DOMContentLoaded', function() {
  const form = document.getElementById('registroForm');
  const mensaje = document.getElementById('mensaje');

  if (!form) return;

  // Manejar el envío del formulario
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const email = document.getElementById('email').value.trim();
    const fecha = document.getElementById('fecha').value;
    const telefono = document.getElementById('telefono').value.trim();
    const password = document.getElementById('password').value;
    const confirmar = document.getElementById('confirmar').value;

    // Validaciones
    if (!validarEmail(email)) {
      mostrarMensaje('❌ Por favor, ingresa un correo Gmail válido.', 'error');
      return;
    }

    if (password !== confirmar) {
      mostrarMensaje('❌ Las contraseñas no coinciden.', 'error');
      return;
    }

    if (password.length < 6) {
      mostrarMensaje('❌ La contraseña debe tener al menos 6 caracteres.', 'error');
      return;
    }

    if (!validarEdad(fecha)) {
      mostrarMensaje('❌ Debes ser mayor de 13 años para registrarte.', 'error');
      return;
    }

    // Registrar en MySQL
    mostrarMensaje('⏳ Registrando usuario...', 'success');
    const resultado = await registrarUsuario({
      email: email,
      telefono: telefono,
      fechaNacimiento: fecha,
      password: password  // Enviar contraseña sin hash, el servidor la procesará
    });
    
    if (resultado.success) {
      mostrarMensaje('✅ ¡Registro completado exitosamente! Redirigiendo...', 'success');
      form.reset();
      
      // Guardar sesión
      guardarSesion({ id: resultado.id, email: email });
      
      // Redirigir al index después de 2 segundos
      setTimeout(() => {
        window.location.href = 'index.html';
      }, 2000);
    } else {
      mostrarMensaje('❌ ' + resultado.error, 'error');
    }
  });

  // Mostrar estadísticas de usuarios
  mostrarEstadisticas();
});

// Mostrar cantidad de usuarios registrados
async function mostrarEstadisticas() {
  const estadisticasDiv = document.getElementById('estadisticas');
  if (!estadisticasDiv) return;
  
  try {
    const usuarios = await obtenerUsuarios();
    const total = usuarios.length;
    estadisticasDiv.textContent = 
      `👥 ${total} usuario${total !== 1 ? 's' : ''} registrado${total !== 1 ? 's' : ''} en la biblioteca`;
  } catch (error) {
    console.error('Error al cargar estadísticas:', error);
  }
}

// Exportar funciones para uso en otros archivos
if (typeof window !== 'undefined') {
  window.BibliotecaDB = {
    verificarLogin: async (email, password) => {
      return await verificarLogin(email, password);  // El servidor procesa el hash
    },
    obtenerSesionActual,
    cerrarSesion: cerrarSesionAPI,
    contarUsuarios: async () => {
      const usuarios = await obtenerUsuarios();
      return usuarios.length;
    }
  };
}