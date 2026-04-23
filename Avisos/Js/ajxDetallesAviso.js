function cargarDetalles(){
  const params = new URLSearchParams(window.location.search);
  const id = params.get('idAviso');
  fetch(`../controlador/cntAvisosController.php?action=get&idAviso=${id}`)

    .then(r=>r.json())
    .then(d=>{

        if(!d.success){ alert('No encontrado'); return; }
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
document.addEventListener('DOMContentLoaded', cargarDetalles);
