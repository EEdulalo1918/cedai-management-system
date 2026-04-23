// Cargar datos iniciales
function cargarServicio() {
    const params = new URLSearchParams(window.location.search);
    const id = params.get('idServicio');
  //BASE DE DATOS
    fetch(`../controlador/cntServiciosController.php?action=get&idServicio=${id}`)

    .then(r=>r.json())
    .then(d=>{

        if(!d.success) { alert('No encontrado'); return; }
        const u = d.data;   

        document.getElementById('servicioId').value = u.idServicio;
        document.getElementById('nombreServicio').value = u.nomServicio;
        document.getElementById('descripcion').value = u.descServicio;
    });
}
document.addEventListener('DOMContentLoaded', cargarServicio);

// Submit edición
document.getElementById('formEditarServicio').addEventListener('submit', e => {
    e.preventDefault();
    const fd = new FormData(e.target);
    fd.append('action','update');
    fetch('../controlador/cntServiciosController.php', { method:'POST', body: fd })
        .then(r=>r.json())
        .then(resp=>{
            if(resp.success){ alert('Servicio Actualizado'); window.location.href='vtaServicios.php'; }
            else { alert(resp.message || 'Error al actualizar'); }
        });
});
