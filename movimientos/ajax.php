<?php
require_once '../auth/auth.php';
require_once '../config/db.php';

header('Content-Type: application/json');

$accion = $_REQUEST['accion'] ?? '';

try {
    if ($accion === 'leer') {
        $stmt = $pdo->query("SELECT m.*, p.nombre as producto, u.nombre as usuario FROM movimientos m JOIN productos p ON m.producto_id = p.id JOIN usuarios u ON m.usuario_id = u.id ORDER BY m.id DESC");
        echo json_encode($stmt->fetchAll());
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $producto_id = $_POST['producto_id'];
        $tipo = $_POST['tipo'];
        $cantidad = (int)$_POST['cantidad'];
        $motivo = trim($_POST['motivo']);
        $usuario_id = $_SESSION['usuario_id'];

        if ($cantidad <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'La cantidad debe ser mayor a cero.']);
            exit;
        }

        $pdo->beginTransaction();

        $stmt = $pdo->prepare("SELECT stock, nombre FROM productos WHERE id = ?");
        $stmt->execute([$producto_id]);
        $producto = $stmt->fetch();

        if (!$producto) {
            throw new Exception("Producto no encontrado.");
        }

        if ($tipo === 'salida' && $producto['stock'] < $cantidad) {
            throw new Exception("Stock insuficiente. Solo hay {$producto['stock']} unidades de {$producto['nombre']}.");
        }

        $stmt = $pdo->prepare("INSERT INTO movimientos (producto_id, tipo, cantidad, motivo, usuario_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$producto_id, $tipo, $cantidad, $motivo, $usuario_id]);

        $nuevo_stock = $tipo === 'entrada' ? $producto['stock'] + $cantidad : $producto['stock'] - $cantidad;
        $stmt = $pdo->prepare("UPDATE productos SET stock = ? WHERE id = ?");
        $stmt->execute([$nuevo_stock, $producto_id]);

        $pdo->commit();
        echo json_encode(['status' => 'success', 'message' => 'Movimiento registrado y stock actualizado.']);
        exit;
    }

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>