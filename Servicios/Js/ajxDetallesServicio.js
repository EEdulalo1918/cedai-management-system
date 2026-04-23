function cargarDetalles(){
  const params = new URLSearchParams(window.location.search);
  const id = params.get('idServicio');
  fetch(`../controlador/cntServiciosController.php?action=get&idServicio=${id}`)

    .then(r=>r.json())
    .then(d=>{

        if(!d.success){ alert('No encontrado'); return; }
        const u = d.data;

        document.getElementById('servicioId').value = u.idServicio;
        document.getElementById('nombreServicio').value = u.nomServicio;
        document.getElementById('descripcion').value = u.descServicio;
    });
}
document.addEventListener('DOMContentLoaded', cargarDetalles);
