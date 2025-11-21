<?php
/**
 * API para gestión de libros
 * Endpoints: GET, POST, PUT, DELETE
 */

require_once 'config.php';

$pdo = conectarDB();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Obtener todos los libros o uno específico
        if (isset($_GET['id'])) {
            // Obtener un libro específico
            $stmt = $pdo->prepare("SELECT * FROM libros WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $libro = $stmt->fetch();
            
            if ($libro) {
                responderJSON(['success' => true, 'libro' => $libro]);
            } else {
                responderJSON(['success' => false, 'error' => 'Libro no encontrado'], 404);
            }
        } else {
            // Obtener todos los libros ordenados por fecha
            $stmt = $pdo->query("SELECT * FROM libros ORDER BY fecha DESC");
            $libros = $stmt->fetchAll();
            
            responderJSON(['success' => true, 'libros' => $libros]);
        }
        break;
        
    case 'POST':
        // Agregar un nuevo libro
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['titulo']) || !isset($data['autor']) || !isset($data['genero']) || 
            !isset($data['imagen']) || !isset($data['enlace'])) {
            responderJSON(['success' => false, 'error' => 'Faltan campos requeridos'], 400);
        }
        
        try {
            $stmt = $pdo->prepare("
                INSERT INTO libros (titulo, autor, genero, imagen, enlace, fecha) 
                VALUES (?, ?, ?, ?, ?, NOW())
            ");
            
            $stmt->execute([
                $data['titulo'],
                $data['autor'],
                $data['genero'],
                $data['imagen'],
                $data['enlace']
            ]);
            
            $id = $pdo->lastInsertId();
            responderJSON(['success' => true, 'id' => $id], 201);
        } catch (PDOException $e) {
            responderJSON(['success' => false, 'error' => 'Error al agregar libro: ' . $e->getMessage()], 500);
        }
        break;
        
    case 'PUT':
        // Actualizar un libro
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['id'])) {
            responderJSON(['success' => false, 'error' => 'ID de libro requerido'], 400);
        }
        
        try {
            $campos = [];
            $valores = [];
            
            if (isset($data['titulo'])) {
                $campos[] = "titulo = ?";
                $valores[] = $data['titulo'];
            }
            if (isset($data['autor'])) {
                $campos[] = "autor = ?";
                $valores[] = $data['autor'];
            }
            if (isset($data['genero'])) {
                $campos[] = "genero = ?";
                $valores[] = $data['genero'];
            }
            if (isset($data['imagen'])) {
                $campos[] = "imagen = ?";
                $valores[] = $data['imagen'];
            }
            if (isset($data['enlace'])) {
                $campos[] = "enlace = ?";
                $valores[] = $data['enlace'];
            }
            
            if (empty($campos)) {
                responderJSON(['success' => false, 'error' => 'No hay campos para actualizar'], 400);
            }
            
            $valores[] = $data['id'];
            $sql = "UPDATE libros SET " . implode(', ', $campos) . " WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($valores);
            
            if ($stmt->rowCount() > 0) {
                responderJSON(['success' => true]);
            } else {
                responderJSON(['success' => false, 'error' => 'Libro no encontrado'], 404);
            }
        } catch (PDOException $e) {
            responderJSON(['success' => false, 'error' => 'Error al actualizar libro: ' . $e->getMessage()], 500);
        }
        break;
        
    case 'DELETE':
        // Eliminar un libro
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['id']) && !isset($_GET['id'])) {
            responderJSON(['success' => false, 'error' => 'ID de libro requerido'], 400);
        }
        
        $id = isset($data['id']) ? $data['id'] : $_GET['id'];
        
        try {
            $stmt = $pdo->prepare("DELETE FROM libros WHERE id = ?");
            $stmt->execute([$id]);
            
            if ($stmt->rowCount() > 0) {
                responderJSON(['success' => true]);
            } else {
                responderJSON(['success' => false, 'error' => 'Libro no encontrado'], 404);
            }
        } catch (PDOException $e) {
            responderJSON(['success' => false, 'error' => 'Error al eliminar libro: ' . $e->getMessage()], 500);
        }
        break;
        
    default:
        responderJSON(['success' => false, 'error' => 'Método no permitido'], 405);
        break;
}

