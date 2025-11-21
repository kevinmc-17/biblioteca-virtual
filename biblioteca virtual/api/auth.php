<?php
/**
 * API para autenticación de usuarios
 * Endpoints: POST (login, verificar)
 */

require_once 'config.php';

$pdo = conectarDB();
$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'POST') {
    responderJSON(['success' => false, 'error' => 'Método no permitido'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);
$action = isset($data['action']) ? $data['action'] : 'login';

switch ($action) {
    case 'login':
        // Verificar credenciales de login
        if (!isset($data['email']) || !isset($data['password'])) {
            responderJSON(['success' => false, 'error' => 'Email y contraseña requeridos'], 400);
        }
        
        $email = $data['email'];
        $passwordHash = hashPassword($data['password']);
        
        try {
            $stmt = $pdo->prepare("SELECT id, email, telefono, fecha_nacimiento, fecha_registro, activo FROM usuarios WHERE email = ? AND password = ? AND activo = TRUE");
            $stmt->execute([$email, $passwordHash]);
            $usuario = $stmt->fetch();
            
            if ($usuario) {
                responderJSON([
                    'success' => true,
                    'usuario' => $usuario
                ]);
            } else {
                responderJSON(['success' => false, 'error' => 'Credenciales incorrectas'], 401);
            }
        } catch (PDOException $e) {
            responderJSON(['success' => false, 'error' => 'Error al verificar credenciales: ' . $e->getMessage()], 500);
        }
        break;
        
    case 'verificar':
        // Verificar si un email existe (para registro)
        if (!isset($data['email'])) {
            responderJSON(['success' => false, 'error' => 'Email requerido'], 400);
        }
        
        try {
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$data['email']]);
            $existe = $stmt->fetch() !== false;
            
            responderJSON([
                'success' => true,
                'existe' => $existe
            ]);
        } catch (PDOException $e) {
            responderJSON(['success' => false, 'error' => 'Error al verificar email: ' . $e->getMessage()], 500);
        }
        break;
        
    default:
        responderJSON(['success' => false, 'error' => 'Acción no válida'], 400);
        break;
}

