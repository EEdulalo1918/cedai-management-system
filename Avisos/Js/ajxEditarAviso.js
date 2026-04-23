// Cargar datos iniciales
function cargarDatos() {
    const params = new URLSearchParams(window.location.search);
    const id = params.get('idAviso');
  //BASE DE DATOS
    fetch(`../controlador/cntAvisosController.php?action=get&idAviso=${id}`)

    .then(r=>r.json())
    .then(d=>{

        if(!d.success) { alert('No encontrado'); return; }
        const u = d.data;   

        document.getElementById('avisoId').value = u.idAviso;
        document.getElementById('titulo').value = u.titulo;
        document.getElementById('descripcion').value = u.descAviso;
        document.getElementById('fechaHora').value = u.fechaHora;
        document.getElementById('estado'). value = u.estado;
        const img = document.getElementById('imagenAvisos');
        if (img) { img.src = `../controlador/cntAvisosController.php?action=image&name=${u.img}`; }
    });
}
document.addEventListener('DOMContentLoaded', cargarDatos);

// Submit edición
document.getElementById('formEditarAviso').addEventListener('submit', e => {
    e.preventDefault();
    const fd = new FormData(e.target);
    fd.append('action','update');
    fetch('../controlador/cntAvisosController.php', { method:'POST', body: fd })
        .then(r=>r.json())
        .then(resp=>{
            if(resp.success){ alert('Aviso Actualizado'); window.location.href='vtaAvisos.php'; }
            else { alert(resp.message || 'Error al actualizar'); }
        });
});
