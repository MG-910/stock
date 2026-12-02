<?php
require_once '../auth/auth.php';
require_once '../config/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT imagen_ruta, pdf_ruta FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $producto = $stmt->fetch();

    if ($producto) {
        if (!empty($producto['imagen_ruta']) && file_exists('../uploads/imagenes/' . $producto['imagen_ruta'])) {
            unlink('../uploads/imagenes/' . $producto['imagen_ruta']);
        }
        if (!empty($producto['pdf_ruta']) && file_exists('../uploads/pdfs/' . $producto['pdf_ruta'])) {
            unlink('../uploads/pdfs/' . $producto['pdf_ruta']);
        }

        $stmt = $pdo->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        
        header("Location: index.php");
        exit;
    }
} catch (PDOException $e) {
    die("Error al eliminar: " . $e->getMessage());
}
?>