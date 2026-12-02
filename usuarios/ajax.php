<?php
require_once '../auth/auth.php';
require_once '../config/db.php';

requerirRol(['admin']);

header('Content-Type: application/json');

$accion = $_REQUEST['accion'] ?? '';

try {
    if ($accion === 'leer') {
        $stmt = $pdo->query("SELECT id, nombre, email, rol, activo FROM usuarios ORDER BY id DESC");
        echo json_encode($stmt->fetchAll());
        exit;
    }

    if ($accion === 'crear') {
        $nombre = trim($_POST['nombre']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $rol = $_POST['rol'];

        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(['status' => 'error', 'message' => 'El correo ya está registrado.']);
            exit;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $email, $hash, $rol]);
        echo json_encode(['status' => 'success', 'message' => 'Usuario creado correctamente']);
        exit;
    }

    if ($accion === 'editar') {
        $id = $_POST['id'];
        $nombre = trim($_POST['nombre']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $rol = $_POST['rol'];

        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            echo json_encode(['status' => 'error', 'message' => 'El correo ya está en uso por otro usuario.']);
            exit;
        }

        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE usuarios SET nombre=?, email=?, password_hash=?, rol=? WHERE id=?");
            $stmt->execute([$nombre, $email, $hash, $rol, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE usuarios SET nombre=?, email=?, rol=? WHERE id=?");
            $stmt->execute([$nombre, $email, $rol, $id]);
        }
        echo json_encode(['status' => 'success', 'message' => 'Usuario actualizado correctamente']);
        exit;
    }

    if ($accion === 'estado') {
        $id = $_POST['id'];
        $estado = $_POST['estado'];

        if ($id == $_SESSION['usuario_id'] && $estado == 0) {
            echo json_encode(['status' => 'error', 'message' => 'No puedes desactivar tu propia cuenta.']);
            exit;
        }

        $stmt = $pdo->prepare("UPDATE usuarios SET activo=? WHERE id=?");
        $stmt->execute([$estado, $id]);
        echo json_encode(['status' => 'success', 'message' => 'Estado actualizado correctamente']);
        exit;
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error de BD: ' . $e->getMessage()]);
}
?>