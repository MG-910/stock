<?php
require_once '../auth/auth.php';
require_once '../config/db.php';

requerirRol(['admin']);

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Gestión de Usuarios</h3>
    <button class="btn btn-primary" onclick="abrirModalCrear()">Nuevo Usuario</button>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tablaUsuarios" class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalUsuario" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloModal">Nuevo Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formUsuario">
                    <input type="hidden" id="id_usuario" name="id">
                    <input type="hidden" id="accion" name="accion" value="crear">
                    <div class="mb-3">
                        <label class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <small class="text-muted" id="ayuda_password">Obligatorio para nuevos usuarios.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rol</label>
                        <select class="form-select" id="rol" name="rol" required>
                            <option value="consulta">Consulta (Solo lectura)</option>
                            <option value="almacenero">Almacenero (Inventario)</option>
                            <option value="admin">Administrador (Total)</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarUsuario()">Guardar</button>
            </div>
        </div>
    </div>
</div>

<script>
let modalUsuario;
let idUsuarioActual = null;

document.addEventListener('DOMContentLoaded', function() {
    modalUsuario = new bootstrap.Modal(document.getElementById('modalUsuario'));
    cargarUsuarios();
});

function cargarUsuarios() {
    fetch('ajax.php?accion=leer')
        .then(res => res.json())
        .then(data => {
            if ($.fn.DataTable.isDataTable('#tablaUsuarios')) {
                $('#tablaUsuarios').DataTable().destroy();
            }
            let html = '';
            data.forEach(u => {
                let badge = u.activo == 1 ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Inactivo</span>';
                let btnEstado = u.activo == 1 
                    ? `<button class="btn btn-sm btn-outline-secondary" onclick="cambiarEstado(${u.id}, 0)">Desactivar</button>`
                    : `<button class="btn btn-sm btn-outline-success" onclick="cambiarEstado(${u.id}, 1)">Activar</button>`;
                
                html += `<tr>
                    <td>${u.id}</td>
                    <td>${u.nombre}</td>
                    <td>${u.email}</td>
                    <td class="text-capitalize">${u.rol}</td>
                    <td>${badge}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" onclick="abrirModalEditar(${u.id}, '${u.nombre}', '${u.email}', '${u.rol}')">Editar</button>
                        ${btnEstado}
                    </td>
                </tr>`;
            });
            document.querySelector('#tablaUsuarios tbody').innerHTML = html;
            $('#tablaUsuarios').DataTable({
                "language": { "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json" }
            });
        });
}

function abrirModalCrear() {
    document.getElementById('formUsuario').reset();
    document.getElementById('id_usuario').value = '';
    document.getElementById('accion').value = 'crear';
    document.getElementById('tituloModal').innerText = 'Nuevo Usuario';
    document.getElementById('password').required = true;
    document.getElementById('ayuda_password').innerText = 'Obligatorio para nuevos usuarios.';
    modalUsuario.show();
}

function abrirModalEditar(id, nombre, email, rol) {
    document.getElementById('id_usuario').value = id;
    document.getElementById('nombre').value = nombre;
    document.getElementById('email').value = email;
    document.getElementById('rol').value = rol;
    document.getElementById('password').value = '';
    document.getElementById('password').required = false;
    document.getElementById('accion').value = 'editar';
    document.getElementById('tituloModal').innerText = 'Editar Usuario';
    document.getElementById('ayuda_password').innerText = 'Dejar en blanco para mantener la contraseña actual.';
    modalUsuario.show();
}

function guardarUsuario() {
    const form = document.getElementById('formUsuario');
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
            modalUsuario.hide();
            alertaExito(data.message);
            cargarUsuarios();
        } else {
            alertaError(data.message);
        }
    });
}

function cambiarEstado(id, estado) {
    Swal.fire({
        title: '¿Cambiar estado?',
        text: "El usuario cambiará su acceso al sistema.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, cambiar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('accion', 'estado');
            formData.append('id', id);
            formData.append('estado', estado);

            fetch('ajax.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    contador_stockim++;
                    alertaExito(data.message);
                    cargarUsuarios();
                } else {
                    alertaError(data.message);
                }
            });
        }
    });
}
</script>

<?php require_once '../includes/footer.php'; ?>