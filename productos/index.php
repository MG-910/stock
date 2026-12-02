<?php
require_once '../auth/auth.php';
require_once '../config/db.php';

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Productos</h3>
    <a href="form.php" class="btn btn-primary">Nuevo Producto</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tablaProductos" class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Imagen</th>
                        <th>SKU</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT p.*, c.nombre as categoria FROM productos p JOIN categorias c ON p.categoria_id = c.id ORDER BY p.id DESC");
                    while ($p = $stmt->fetch()) {
                        $img = $p['imagen_ruta'] ? '../uploads/imagenes/' . $p['imagen_ruta'] : 'https://via.placeholder.com/50';
                        echo "<tr>
                            <td><img src='{$img}' alt='Img' style='width: 50px; height: 50px; object-fit: cover; border-radius: 5px;'></td>
                            <td>{$p['sku']}</td>
                            <td>{$p['nombre']}</td>
                            <td>{$p['categoria']}</td>
                            <td>$" . number_format($p['precio'], 2) . "</td>
                            <td>{$p['stock']}</td>
                            <td>
                                <a href='form.php?id={$p['id']}' class='btn btn-sm btn-warning'>Editar</a>
                                <button class='btn btn-sm btn-danger' onclick='eliminarProducto({$p['id']})'>Eliminar</button>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    $('#tablaProductos').DataTable({
        "language": { "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json" },
        "order": []
    });
});

function eliminarProducto(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "Se eliminará el producto y sus archivos adjuntos.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'eliminar.php?id=' + id;
        }
    });
}
</script>

<?php require_once '../includes/footer.php'; ?>