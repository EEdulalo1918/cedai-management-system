// Cargar usuarios
function cargarRecuerdos() {
    fetch('../controlador/cntAvisosController.php?action=list')
        .then(r => r.json())
        .then(data => {
            const tbody = document.getElementById('AvisosTable');
            tbody.innerHTML = '';

            data.data.forEach(u => {
                const tr = document.createElement('tr');//creamos la fila 

                // columna para el id 
                const tdId = document.createElement('td');//creamos la celda
                tdId.textContent = u.idAviso;//asigna el id al content
                tr.appendChild(tdId);//agregar el idAviso al cuerpo de la tabla(tbody)

                // columna para el nombre
                const tdTitulo = document.createElement('td');
                tdTitulo.textContent = u.titulo;
                tr.appendChild(tdTitulo);

                //columna para saber si esta activo o no
                const tdEstado = document.createElement('td');
                tdEstado.textContent = u.estado;
                tr.appendChild(tdEstado);


                // imgRecuerdo
                const tdImg = document.createElement('td');
                if (u.img) {
                    const Img = document.createElement('img');
                    Img.classList.add('imgTabla');//le asignamos la clase imgTabla
                    Img.src = `../controlador/cntAvisosController.php?action=image&name=${u.img}`;
                    Img.alt = 'Imagen';
                    tdImg.appendChild(Img);
                } else {
                    tdImg.textContent = 'Sin imagen';
                }
                tr.appendChild(tdImg);

                // detalles
                const tdDetalles = document.createElement('td');//celda
                const aDetalles = document.createElement('a');//enlace
                aDetalles.classList.add('aDetalles');//asignamos clase 
                aDetalles.href = `vtaDetalles.php?idAviso=${u.idAviso}`;//le agregamos un enlace
                aDetalles.textContent = 'Ver más..';//texto visible en la pagina
                tdDetalles.appendChild(aDetalles);
                tr.appendChild(tdDetalles);

                //Editar
                const tdEditar = document.createElement('td');//creamos la celda
                const aEditar = document.createElement('a');//creamos la etiqueta de enlace
                aEditar.classList.add('aEdit');//clase 
                aEditar.href = `vtaEditar.php?idAviso=${u.idAviso}`;//enlace
                aEditar.textContent = 'Editar';//texto visible en la pagina
                tdEditar.appendChild(aEditar);
                tr.appendChild(tdEditar);

                // Eliminar
                const tdEliminar = document.createElement('td');
                const btnEliminar = document.createElement('button');
                btnEliminar.classList.add('btnDelete');
                btnEliminar.dataset.id = u.idAviso;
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
                    fd.append('idAviso', id);

                    fetch('../controlador/cntAvisosController.php', { 
                        method:'POST', 
                        body: fd 
                    })
                    .then(r => r.json())
                    .then(resp => { 
                        if(resp.success){ 
                            cargarRecuerdos(); 
                        } else { 
                            alert('No se pudo eliminar'); 
                        }
                    });
                });
            });
        });
}

document.addEventListener('DOMContentLoaded', cargarRecuerdos);

