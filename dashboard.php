<?php
require_once 'auth/auth.php';
require_once 'config/db.php';

$total_productos = $pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();
$stock_bajo = $pdo->query("SELECT COUNT(*) FROM productos WHERE stock < 10")->fetchColumn();
$valor_total = $pdo->query("SELECT SUM(precio * stock) FROM productos")->fetchColumn() ?: 0;
$movs_hoy = $pdo->query("SELECT COUNT(*) FROM movimientos WHERE DATE(creado_en) = CURDATE()")->fetchColumn();

$movs = $pdo->query("SELECT m.*, p.nombre as producto, u.nombre as usuario FROM movimientos m JOIN productos p ON m.producto_id = p.id JOIN usuarios u ON m.usuario_id = u.id ORDER BY m.creado_en DESC LIMIT 5")->fetchAll();

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<h3 class="mb-4 fw-bold">Panel de Control</h3>

<?php if (isset($_GET['error']) && $_GET['error'] === 'acceso_denegado'): ?>
    <script>document.addEventListener('DOMContentLoaded', () => { alertaError('No tienes permisos para acceder a esa sección.'); });</script>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted mb-2">Total Productos</h6>
                <h3 class="mb-0 fw-bold"><?= $total_productos ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted mb-2">Stock Bajo (< 10)</h6>
                <h3 class="mb-0 text-danger fw-bold"><?= $stock_bajo ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted mb-2">Valor Inventario</h6>
                <h3 class="mb-0 fw-bold">$<?= number_format($valor_total, 2) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted mb-2">Movimientos Hoy</h6>
                <h3 class="mb-0 fw-bold"><?= $movs_hoy ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold">Últimos Movimientos</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Producto</th>
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>Usuario</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($movs as $m): ?>
                <tr>
                    <td><?= date('d/m/Y H:i', strtotime($m['creado_en'])) ?></td>
                    <td><?= htmlspecialchars($m['producto']) ?></td>
                    <td>
                        <span class="badge <?= $m['tipo'] == 'entrada' ? 'bg-success' : 'bg-danger' ?>">
                            <?= ucfirst($m['tipo']) ?>
                        </span>
                    </td>
                    <td><?= $m['cantidad'] ?></td>
                    <td><?= htmlspecialchars($m['usuario']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($movs)): ?>
                <tr><td colspan="5" class="text-center py-3 text-muted">No hay movimientos registrados</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>