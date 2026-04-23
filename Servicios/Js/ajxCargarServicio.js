// Cargar usuarios
function cargarServicios() {
    fetch('../controlador/cntServiciosController.php?action=list')
        .then(r => r.json())
        .then(data => {
            const tbody = document.getElementById('ServiciosTable');
            tbody.innerHTML = '';

            data.data.forEach(u => {
                const tr = document.createElement('tr');//creamos la fila 

                // columna para el id 
                const tdId = document.createElement('td');//creamos la celda
                tdId.textContent = u.idServicio;//asigna el id al content
                tr.appendChild(tdId);//agregar el idServicio al cuerpo de la tabla(tbody)

                // columna para el nombre
                const tdNombreS = document.createElement('td');
                tdNombreS.textContent = u.nomServicio;
                tr.appendChild(tdNombreS);


                //descripcion
                const tdDescripcion = document.createElement('td');
                // mostrar solo los primeros 50 caracteres
                const maxLength = 50;
                let descripcionCorta = u.descServicio;
                if (descripcionCorta.length > maxLength) {
                    descripcionCorta = descripcionCorta.substring(0, maxLength) + '...';
                }
                
                tdDescripcion.textContent = descripcionCorta;
                tr.appendChild(tdDescripcion);


                // detalles
                const tdDetalles = document.createElement('td');//celda
                const aDetalles = document.createElement('a');//enlace
                aDetalles.classList.add('aDetalles');//asignamos clase 
                aDetalles.href = `vtaDetallesServicio.php?idServicio=${u.idServicio}`;//le agregamos un enlace
                aDetalles.textContent = 'Ver más..';//texto visible en la pagina
                tdDetalles.appendChild(aDetalles);
                tr.appendChild(tdDetalles);

                //Editar
                const tdEditar = document.createElement('td');//creamos la celda
                const aEditar = document.createElement('a');//creamos la etiqueta de enlace
                aEditar.classList.add('aEdit');//clase 
                aEditar.href = `vtaEditarServicio.php?idServicio=${u.idServicio}`;//enlace
                aEditar.textContent = 'Editar';//texto visible en la pagina
                tdEditar.appendChild(aEditar);
                tr.appendChild(tdEditar);

                // Eliminar
                const tdEliminar = document.createElement('td');
                const btnEliminar = document.createElement('button');
                btnEliminar.classList.add('btnDelete');
                btnEliminar.dataset.id = u.idServicio;
                btnEliminar.textContent = 'Eliminar';
                tdEliminar.appendChild(btnEliminar);
                tr.appendChild(tdEliminar);

                // agregamos la fila al tbody
                tbody.appendChild(tr);
            });

            // eliminar
            tbody.querySelectorAll('.btnDelete').forEach(btn => {
                btn.addEventListener('click', e => {
                    const id = e.target.getAttribute('data-id');
                    if (!confirm('¿Eliminar registro?')) return;

                    const fd = new FormData();
                    fd.append('action','delete');
                    fd.append('idServicio', id);

                    fetch('../controlador/cntServiciosController.php', { 
                        method:'POST', 
                        body: fd 
                    })
                    .then(r => r.json())
                    .then(resp => { 
                        if(resp.success){ 
                            cargarServicios(); 
                        } else { 
                            alert('No se pudo eliminar'); 
                        }
                    });
                });
            });
        });
}

document.addEventListener('DOMContentLoaded', cargarServicios);

