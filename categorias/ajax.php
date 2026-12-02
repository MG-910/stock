<?php
require_once '../auth/auth.php';
require_once '../config/db.php';

header('Content-Type: application/json');

$accion = $_REQUEST['accion'] ?? '';

try {
    if ($accion === 'leer') {
        $stmt = $pdo->query("SELECT * FROM categorias ORDER BY id DESC");
        echo json_encode($stmt->fetchAll());
        exit;
    }

    if ($accion === 'crear') {
        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        
        if (empty($nombre)) {
            echo json_encode(['status' => 'error', 'message' => 'El nombre es obligatorio']);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)");
        $stmt->execute([$nombre, $descripcion]);
        echo json_encode(['status' => 'success', 'message' => 'Categoría creada correctamente']);
        exit;
    }

    if ($accion === 'editar') {
        $id = $_POST['id'];
        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        
        if (empty($nombre)) {
            echo json_encode(['status' => 'error', 'message' => 'El nombre es obligatorio']);
            exit;
        }

        $stmt = $pdo->prepare("UPDATE categorias SET nombre = ?, descripcion = ? WHERE id = ?");
        $stmt->execute([$nombre, $descripcion, $id]);
        echo json_encode(['status' => 'success', 'message' => 'Categoría actualizada correctamente']);
        exit;
    }

    if ($accion === 'eliminar') {
        $id = $_POST['id'];
        
        // Validación de lógica: No eliminar si tiene productos
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM productos WHERE categoria_id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() > 0) {
            echo json_encode(['status' => 'error', 'message' => 'No se puede eliminar la categoría porque tiene productos asociados.']);
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM categorias WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Categoría eliminada correctamente']);
        exit;
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error en la base de datos: ' . $e->getMessage()]);
}
?>