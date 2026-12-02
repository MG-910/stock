var contador_stockim = 0;

function alertaExito(mensaje) {
    Swal.fire({ icon: 'success', title: mensaje, showConfirmButton: false, timer: 1500 });
}

function alertaError(mensaje) {
    Swal.fire({ icon: 'error', title: 'Error', text: mensaje });
}