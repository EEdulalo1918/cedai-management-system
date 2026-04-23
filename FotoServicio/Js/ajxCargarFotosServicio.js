// Cargar lista de servicios para el dropdown
function cargarServicios() {
    return fetch('../controlador/cntFotosServicioController.php?action=getServicios')
        .then(r => r.json())
        .then(data => {
            if (!data.success) {
                console.error('Error al cargar servicios');
                return;
            }

            const select = document.getElementById('selectServicio');
            select.innerHTML = '<option value="">Seleccione un servicio</option>';
            
            data.data.forEach(servicio => {
                const option = document.createElement('option');
                option.value = servicio.idServicio;
                option.textContent = servicio.nomServicio;
                select.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

// Cargar fotos servicios
function cargarFotosServicios() {
    fetch('../controlador/cntFotosServicioController.php?action=list')
        .then(r => r.json())
        .then(data => {
            if (!data.success) {
                alert('Error al cargar datos');
                return;
            }

            const tbody = document.getElementById('FotosServicioTableBody');
            tbody.innerHTML = '';

            data.data.forEach(u => {
                const tr = document.createElement('tr');

                // ID
                const tdId = document.createElement('td');
                tdId.textContent = u.idFoto;
                tr.appendChild(tdId);

                // Nombre de la foto
                const tdNomFto = document.createElement('td');
                tdNomFto.textContent = u.nomFoto;
                tr.appendChild(tdNomFto);

                // Imagen
                const tdImagen = document.createElement('td');
                if (u.nomFoto) {
                    const img = document.createElement('img');
                    img.src = '../assets/img/' + u.nomFoto;
                    img.alt = u.nomFoto;
                    img.classList.add('imagen-miniatura');
                    img.onerror = function() {
                        this.style.display = 'none';
                        const div = document.createElement('div');
                        div.classList.add('sin-imagen');
                        div.textContent = 'No encontrada';
                        tdImagen.appendChild(div);
                    };
                    tdImagen.appendChild(img);
                } else {
                    const div = document.createElement('div');
                    div.classList.add('sin-imagen');
                    div.textContent = 'Sin imagen';
                    tdImagen.appendChild(div);
                }
                tr.appendChild(tdImagen);

                // Servicio Asociado
                const tdServicio = document.createElement('td');
                tdServicio.classList.add('servicio-info');
                if (u.nomServicio) {
                    const divNombre = document.createElement('div');
                    divNombre.classList.add('servicio-nombre');
                    divNombre.textContent = u.nomServicio;
                    tdServicio.appendChild(divNombre);
                    
                    if (u.descServicio) {
                        const divDesc = document.createElement('div');
                        divDesc.classList.add('servicio-desc');
                        divDesc.textContent = u.descServicio.length > 50 ? 
                            u.descServicio.substring(0, 40) + '...' : u.descServicio;
                        tdServicio.appendChild(divDesc);
                    }
                    
                    const divId = document.createElement('div');
                    divId.style.fontSize = '12px';
                    divId.style.color = '#010101ff';
                    divId.textContent = `ID: ${u.idservicio}`;
                    tdServicio.appendChild(divId);
                } else {
                    tdServicio.textContent = 'Sin servicio asignado';
                    tdServicio.style.color = '#999';
                }
                tr.appendChild(tdServicio);

                // Detalles
                const tdDetalles = document.createElement('td');
                const aDetalles = document.createElement('a');
                aDetalles.classList.add('aEdit');
                aDetalles.href = `vtaDetallesFotosServicio.php?idFoto=${u.idFoto}`;
                aDetalles.textContent = 'Ver más..';
                tdDetalles.appendChild(aDetalles);
                tr.appendChild(tdDetalles);

                // Eliminar
                const tdEliminar = document.createElement('td');
                const btnEliminar = document.createElement('button');
                btnEliminar.classList.add('btnDelete');
                btnEliminar.dataset.id = u.idFoto;
                btnEliminar.textContent = 'Eliminar';
                tdEliminar.appendChild(btnEliminar);
                tr.appendChild(tdEliminar);

                tbody.appendChild(tr);
            });

            // Eventos para eliminar
            tbody.querySelectorAll('.btnDelete').forEach(btn => {
                btn.addEventListener('click', e => {
                    const id = e.target.getAttribute('data-id');
                    if (!confirm('¿Está seguro de eliminar este registro?')) return;

                    const fd = new FormData();
                    fd.append('action', 'delete');
                    fd.append('idFoto', id);

                    fetch('../controlador/cntFotosServicioController.php', { 
                        method: 'POST', 
                        body: fd 
                    })
                    .then(r => r.json())
                    .then(resp => { 
                        if (resp.success) { 
                            alert('Registro eliminado exitosamente');
                            cargarFotosServicios(); 
                        } else { 
                            alert('No se pudo eliminar: ' + (resp.message || 'Error desconocido')); 
                        }
                    })
                    .catch(error => {
                        alert('Error de conexión: ' + error.message);
                    });
                });
            });
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al cargar los datos');
        });
}

// Función para crear nueva foto servicio
function crearFotoServicio() {
    const idservicio = document.getElementById('selectServicio').value;
    const imagenInput = document.getElementById('fileImagen');
    
    if (!idservicio || !imagenInput.files[0]) {
        alert('Por favor complete todos los campos');
        return;
    }

    const fd = new FormData();
    fd.append('action', 'create');
    fd.append('idservicio', idservicio);
    fd.append('imagenFoto', imagenInput.files[0]);

    fetch('../controlador/cntFotosServicioController.php', {
        method: 'POST',
        body: fd
    })
    .then(r => r.json())
    .then(resp => {
        if (resp.success) {
            alert('Foto de servicio creada exitosamente');
            document.getElementById('formCrear').reset();
            cargarFotosServicios();
        } else {
            alert('Error al crear: ' + (resp.message || 'Error desconocido'));
        }
    })
    .catch(error => {
        alert('Error de conexión: ' + error.message);
    });
}

// Cargar todo al iniciar
document.addEventListener('DOMContentLoaded', function() {
    cargarServicios();
    cargarFotosServicios();
});