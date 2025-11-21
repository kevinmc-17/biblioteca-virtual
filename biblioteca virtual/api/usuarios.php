<?php
/**
 * API para gestión de usuarios
 * Endpoints: GET, POST, PUT, DELETE
 */

require_once 'config.php';

$pdo = conectarDB();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Obtener todos los usuarios o uno específico
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare("SELECT id, email, telefono, fecha_nacimiento, fecha_registro, activo FROM usuarios WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $usuario = $stmt->fetch();
            
            if ($usuario) {
                responderJSON(['success' => true, 'usuario' => $usuario]);
            } else {
                responderJSON(['success' => false, 'error' => 'Usuario no encontrado'], 404);
            }
        } else {
            // Obtener todos los usuarios (sin contraseñas)
            $stmt = $pdo->query("SELECT id, email, telefono, fecha_nacimiento, fecha_registro, activo FROM usuarios ORDER BY fecha_registro DESC");
            $usuarios = $stmt->fetchAll();
            
            responderJSON(['success' => true, 'usuarios' => $usuarios]);
        }
        break;
        
    case 'POST':
        // Registrar un nuevo usuario
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['email']) || !isset($data['telefono']) || 
            !isset($data['fechaNacimiento']) || !isset($data['password'])) {
            responderJSON(['success' => false, 'error' => 'Faltan campos requeridos'], 400);
        }
        
        // Validar email de Gmail
        if (!validarEmailGmail($data['email'])) {
            responderJSON(['success' => false, 'error' => 'Email debe ser de Gmail'], 400);
        }
        
        // Verificar si el email ya existe
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$data['email']]);
        if ($stmt->fetch()) {
            responderJSON(['success' => false, 'error' => 'El email ya está registrado'], 409);
        }
        
        try {
            $passwordHash = hashPassword($data['password']);
            
            $stmt = $pdo->prepare("
                INSERT INTO usuarios (email, telefono, fecha_nacimiento, password, fecha_registro, activo) 
                VALUES (?, ?, ?, ?, NOW(), TRUE)
            ");
            
            $stmt->execute([
                $data['email'],
                $data['telefono'],
                $data['fechaNacimiento'],
                $passwordHash
            ]);
            
            $id = $pdo->lastInsertId();
            responderJSON(['success' => true, 'id' => $id], 201);
        } catch (PDOException $e) {
            responderJSON(['success' => false, 'error' => 'Error al registrar usuario: ' . $e->getMessage()], 500);
        }
        break;
        
    case 'PUT':
        // Actualizar un usuario
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['id'])) {
            responderJSON(['success' => false, 'error' => 'ID de usuario requerido'], 400);
        }
        
        try {
            $campos = [];
            $valores = [];
            
            if (isset($data['telefono'])) {
                $campos[] = "telefono = ?";
                $valores[] = $data['telefono'];
            }
            if (isset($data['activo'])) {
                $campos[] = "activo = ?";
                $valores[] = $data['activo'] ? 1 : 0;
            }
            
            if (empty($campos)) {
                responderJSON(['success' => false, 'error' => 'No hay campos para actualizar'], 400);
            }
            
            $valores[] = $data['id'];
            $sql = "UPDATE usuarios SET " . implode(', ', $campos) . " WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($valores);
            
            if ($stmt->rowCount() > 0) {
                responderJSON(['success' => true]);
            } else {
                responderJSON(['success' => false, 'error' => 'Usuario no encontrado'], 404);
            }
        } catch (PDOException $e) {
            responderJSON(['success' => false, 'error' => 'Error al actualizar usuario: ' . $e->getMessage()], 500);
        }
        break;
        
    case 'DELETE':
        // Eliminar un usuario
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['id']) && !isset($_GET['id'])) {
            responderJSON(['success' => false, 'error' => 'ID de usuario requerido'], 400);
        }
        
        $id = isset($data['id']) ? $data['id'] : $_GET['id'];
        
        try {
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->execute([$id]);
            
            if ($stmt->rowCount() > 0) {
                responderJSON(['success' => true]);
            } else {
                responderJSON(['success' => false, 'error' => 'Usuario no encontrado'], 404);
            }
        } catch (PDOException $e) {
            responderJSON(['success' => false, 'error' => 'Error al eliminar usuario: ' . $e->getMessage()], 500);
        }
        break;
        
    default:
        responderJSON(['success' => false, 'error' => 'Método no permitido'], 405);
        break;
}

