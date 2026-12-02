<?php
require_once '../auth/auth.php';
require_once '../config/db.php';

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Categorías</h3>
    <button class="btn btn-primary" onclick="abrirModalCrear()">Nueva Categoría</button>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tablaCategorias" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCategoria" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloModal">Nueva Categoría</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formCategoria">
                    <input type="hidden" id="id_categoria" name="id">
                    <input type="hidden" id="accion" name="accion" value="crear">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarCategoria()">Guardar</button>
            </div>
        </div>
    </div>
</div>

<script>
let modalCategoria;

document.addEventListener('DOMContentLoaded', function() {
    modalCategoria = new bootstrap.Modal(document.getElementById('modalCategoria'));
    cargarCategorias();
});

function cargarCategorias() {
    fetch('ajax.php?accion=leer')
        .then(res => res.json())
        .then(data => {
            if ($.fn.DataTable.isDataTable('#tablaCategorias')) {
                $('#tablaCategorias').DataTable().destroy();
            }
            let html = '';
            data.forEach(cat => {
                html += `<tr>
                    <td>${cat.id}</td>
                    <td>${cat.nombre}</td>
                    <td>${cat.descripcion}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" onclick="abrirModalEditar(${cat.id}, '${cat.nombre}', '${cat.descripcion}')">Editar</button>
                        <button class="btn btn-sm btn-danger" onclick="eliminarCategoria(${cat.id})">Eliminar</button>
                    </td>
                </tr>`;
            });
            document.querySelector('#tablaCategorias tbody').innerHTML = html;
            $('#tablaCategorias').DataTable({
                "language": { "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json" }
            });
        });
}

function abrirModalCrear() {
    document.getElementById('formCategoria').reset();
    document.getElementById('id_categoria').value = '';
    document.getElementById('accion').value = 'crear';
    document.getElementById('tituloModal').innerText = 'Nueva Categoría';
    modalCategoria.show();
}

function abrirModalEditar(id, nombre, descripcion) {
    document.getElementById('id_categoria').value = id;
    document.getElementById('nombre').value = nombre;
    document.getElementById('descripcion').value = descripcion;
    document.getElementById('accion').value = 'editar';
    document.getElementById('tituloModal').innerText = 'Editar Categoría';
    modalCategoria.show();
}

function guardarCategoria() {
    const form = document.getElementById('formCategoria');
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
            modalCategoria.hide();
            alertaExito(data.message);
            cargarCategorias();
        } else {
            alertaError(data.message);
        }
    });
}

function eliminarCategoria(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "No podrás revertir esto",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('accion', 'eliminar');
            formData.append('id', id);

            fetch('ajax.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    contador_stockim++;
                    alertaExito(data.message);
                    cargarCategorias();
                } else {
                    alertaError(data.message);
                }
            });
        }
    });
}
</script>

<?php require_once '../includes/footer.php'; ?>