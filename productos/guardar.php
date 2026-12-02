<?php
require_once '../auth/auth.php';
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = $_POST['id'] ?: null;
$sku = trim($_POST['sku']);
$nombre = trim($_POST['nombre']);
$categoria_id = $_POST['categoria_id'];
$precio = $_POST['precio'];
$stock = $_POST['stock'];
$descripcion_html = $_POST['descripcion_html'];

$imagen_ruta = null;
$pdf_ruta = null;

if ($id) {
    $stmt = $pdo->prepare("SELECT imagen_ruta, pdf_ruta FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $actual = $stmt->fetch();
    $imagen_ruta = $actual['imagen_ruta'];
    $pdf_ruta = $actual['pdf_ruta'];
}

if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    $permitidos = ['image/jpeg', 'image/png'];
    if (in_array($_FILES['imagen']['type'], $permitidos)) {
        $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nuevo_nombre = uniqid('img_') . '.' . $ext;
        $destino = '../uploads/imagenes/' . $nuevo_nombre;
        
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
            if ($imagen_ruta && file_exists('../uploads/imagenes/' . $imagen_ruta)) {
                unlink('../uploads/imagenes/' . $imagen_ruta);
            }
            $imagen_ruta = $nuevo_nombre;
        }
    }
}

if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] === UPLOAD_ERR_OK) {
    if ($_FILES['pdf']['type'] === 'application/pdf') {
        $ext = pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION);
        $nuevo_nombre = uniqid('pdf_') . '.' . $ext;
        $destino = '../uploads/pdfs/' . $nuevo_nombre;
        
        if (move_uploaded_file($_FILES['pdf']['tmp_name'], $destino)) {
            if ($pdf_ruta && file_exists('../uploads/pdfs/' . $pdf_ruta)) {
                unlink('../uploads/pdfs/' . $pdf_ruta);
            }
            $pdf_ruta = $nuevo_nombre;
        }
    }
}

try {
    if ($id) {
        $stmt = $pdo->prepare("UPDATE productos SET sku = ?, nombre = ?, categoria_id = ?, precio = ?, stock = ?, descripcion_html = ?, imagen_ruta = ?, pdf_ruta = ? WHERE id = ?");
        $stmt->execute([$sku, $nombre, $categoria_id, $precio, $stock, $descripcion_html, $imagen_ruta, $pdf_ruta, $id]);
        $mensaje = "Producto actualizado correctamente.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO productos (sku, nombre, categoria_id, precio, stock, descripcion_html, imagen_ruta, pdf_ruta) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$sku, $nombre, $categoria_id, $precio, $stock, $descripcion_html, $imagen_ruta, $pdf_ruta]);
        $mensaje = "Producto creado correctamente.";
    }

    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: '$mensaje',
                confirmButtonText: 'Aceptar'
            }).then(() => {
                window.location.href = 'index.php';
            });
        });
    </script>";

} catch (PDOException $e) {
    $error = $e->getMessage();
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo guardar: $error'
            }).then(() => {
                window.history.back();
            });
        });
    </script>";
}

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>
<div class="d-flex justify-content-center align-items-center" style="height: 60vh;">
    <h3 class="text-muted">Procesando...</h3>
</div>
<?php require_once '../includes/footer.php'; ?>