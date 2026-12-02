<?php
require_once '../auth/auth.php';
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
$producto = [
    'sku' => '', 
    'nombre' => '', 
    'categoria_id' => '', 
    'precio' => '', 
    'stock' => '', 
    'descripcion_html' => '',
    'imagen_ruta' => null,
    'pdf_ruta' => null
];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $producto = $stmt->fetch();
    if (!$producto) {
        header("Location: index.php");
        exit;
    }
}

$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><?= $id ? 'Editar' : 'Nuevo' ?> Producto</h3>
    <a href="index.php" class="btn btn-secondary">Volver a la lista</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="guardar.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $id ?>">
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" class="form-control" value="<?= htmlspecialchars($producto['sku']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre del Producto</label>
                    <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Categoría</label>
                    <select name="categoria_id" class="form-select" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $producto['categoria_id'] == $c['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" step="0.01" name="precio" class="form-control" value="<?= htmlspecialchars($producto['precio']) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" class="form-control" value="<?= htmlspecialchars($producto['stock']) ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Imagen del Producto (JPG/PNG)</label>
                    <input type="file" name="imagen" class="form-control" accept="image/jpeg, image/png">
                    <?php if (!empty($producto['imagen_ruta'])): ?>
                        <small class="text-muted">Imagen actual: <?= $producto['imagen_ruta'] ?></small>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Ficha Técnica (PDF)</label>
                    <input type="file" name="pdf" class="form-control" accept="application/pdf">
                    <?php if (!empty($producto['pdf_ruta'])): ?>
                        <small class="text-muted">PDF actual: <?= $producto['pdf_ruta'] ?></small>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion_html" id="descripcion"><?= htmlspecialchars($producto['descripcion_html']) ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Guardar Producto</button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

<script>
    $(document).ready(function() {
        $('#descripcion').trumbowyg({
            lang: 'es',
            btns: [
                ['viewHTML'],
                ['formatting'],
                ['strong', 'em', 'del'],
                ['superscript', 'subscript'],
                ['link'],
                ['unorderedList', 'orderedList'],
                ['horizontalRule'],
                ['removeformat'],
                ['fullscreen']
            ]
        });
    });
</script>