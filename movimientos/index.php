<?php
require_once '../auth/auth.php';
require_once '../config/db.php';

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Movimientos de Stock</h3>
    <button class="btn btn-primary" onclick="abrirModalMovimiento()">Nuevo Movimiento</button>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tablaMovimientos" class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Producto</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th>Motivo</th>
                        <th>Usuario</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalMovimiento" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Movimiento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formMovimiento">
                    <div class="mb-3">
                        <label class="form-label">Producto</label>
                        <select name="producto_id" id="producto_id" class="form-select" required>
                            <option value="">Seleccione un producto...</option>
                            <?php
                            $prods = $pdo->query("SELECT id, nombre, sku FROM productos ORDER BY nombre")->fetchAll();
                            foreach ($prods as $p) {
                                echo "<option value='{$p['id']}'>{$p['nombre']} ({$p['sku']})</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipo de Movimiento</label>
                        <select name="tipo" class="form-select" required>
                            <option value="entrada">Entrada (Sumar al stock)</option>
                            <option value="salida">Salida (Restar del stock)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cantidad</label>
                        <input type="number" name="cantidad" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Motivo (Opcional)</label>
                        <input type="text" name="motivo" class="form-control" placeholder="Ej. Compra, Venta, Ajuste...">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarMovimiento()">Guardar</button>
            </div>
        </div>
    </div>
</div>

<script>
let modalMovimiento;

document.addEventListener('DOMContentLoaded', function() {
    modalMovimiento = new bootstrap.Modal(document.getElementById('modalMovimiento'));
    cargarMovimientos();
});

function cargarMovimientos() {
    fetch('ajax.php?accion=leer')
        .then(res => res.json())
        .then(data => {
            if ($.fn.DataTable.isDataTable('#tablaMovimientos')) {
                $('#tablaMovimientos').DataTable().destroy();
            }
            let html = '';
            data.forEach(mov => {
                let badge = mov.tipo === 'entrada' ? 'bg-success' : 'bg-danger';
                html += `<tr>
                    <td>${mov.creado_en}</td>
                    <td>${mov.producto}</td>
                    <td><span class="badge ${badge}">${mov.tipo.toUpperCase()}</span></td>
                    <td>${mov.cantidad}</td>
                    <td>${mov.motivo || '-'}</td>
                    <td>${mov.usuario}</td>
                </tr>`;
            });
            document.querySelector('#tablaMovimientos tbody').innerHTML = html;
            $('#tablaMovimientos').DataTable({
                "language": { "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json" },
                "order": [[0, "desc"]]
            });
        });
}

function abrirModalMovimiento() {
    document.getElementById('formMovimiento').reset();
    modalMovimiento.show();
}

function guardarMovimiento() {
    const form = document.getElementById('formMovimiento');
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    const formData = new FormData(form);
    
    fetch('ajax.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            contador_stockim++;
            modalMovimiento.hide();
            alertaExito(data.message);
            cargarMovimientos();
        } else {
            alertaError(data.message);
        }
    });
}
</script>

<?php require_once '../includes/footer.php'; ?>