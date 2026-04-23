// Cargar lista de servicios
function cargarServicios() {
    return fetch('../controlador/cntFotosServicioController.php?action=getServicios')
        .then(r => r.json())
        .then(data => {
            if (!data.success) {
                console.error('Error al cargar servicios');
                return;
            }

            const select = document.getElementById('nomserv');
            //select.innerHTML = '<option value="">Seleccione un servicio</option>';
            
            data.data.forEach(servicio => {
                const option = document.createElement('option');
                option.value = servicio.idServicio;
                option.textContent = servicio.nomServicio;
                select.appendChild(option);
            });
            
            return data.data;
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

function cargarDetalles(){
    const params = new URLSearchParams(window.location.search);
    const id = params.get('idFoto');
    
    if (!id) {
        alert('ID no especificado');
        return;
    }

    Promise.all([
        cargarServicios(),
        fetch(`../controlador/cntFotosServicioController.php?action=get&idFoto=${id}`).then(r => r.json())
    ]).then(([servicios, d]) => {
        if (!d.success) { 
            alert('No encontrado'); 
            return; 
        }
        const u = d.data;

        document.getElementById('fotoservicioId').value = u.idFoto;
        document.getElementById('nomfto').value = u.nomFoto;
        document.getElementById('nomserv').value = u.idservicio || '';

        // Mostrar imagen actual
        const imagenContainer = document.getElementById('imagenActualContainer');
        if (u.nomFoto) {
            const img = document.createElement('img');
            img.src = '../assets/img/' + u.nomFoto;
            img.alt = u.nomFoto;
            img.classList.add('imagen-actual');
            img.onerror = function() {
                imagenContainer.innerHTML = '<div class="sin-imagen">Imagen no encontrada</div>';
            };
            imagenContainer.innerHTML = '';
            imagenContainer.appendChild(img);
        } else {
            imagenContainer.innerHTML = '<div class="sin-imagen">Sin imagen</div>';
        }

        // Mostrar servicio actual
        const servicioContainer = document.getElementById('servicioActualContainer');
        if (u.nomServicio) {
            servicioContainer.innerHTML = `
                <strong>${u.nomServicio}</strong><br>
                <small> Descripcion: ${u.descServicio || 'Sin descripción'}</small><br>
                <small style="color: #666;">ID: ${u.idservicio}</small>
            `;
        } else {
            servicioContainer.innerHTML = 'Sin servicio asignado';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al cargar los detalles');
    });
}

// Función para actualizar foto servicio
function actualizarFotoServicio() {
    const id = document.getElementById('fotoservicioId').value;
    const idservicio = document.getElementById('nomserv').value;
    const imagenInput = document.getElementById('imagenFoto');
    const nomFotoActual = document.getElementById('nomfto').value;

    if (!idservicio) {
        alert('Por favor seleccione un servicio');
        return;
    }

    const fd = new FormData();
    fd.append('action', 'update');
    fd.append('idFoto', id);
    fd.append('idservicio', idservicio);
    
    // Solo enviar el nombre de la foto si no se sube una nueva imagen
    if (!imagenInput.files[0]) {
        fd.append('nomFoto', nomFotoActual);
    }
    
    if (imagenInput.files[0]) {
        fd.append('imagenFoto', imagenInput.files[0]);
    }

    fetch('../controlador/cntFotosServicioController.php', {
        method: 'POST',
        body: fd
    })
    .then(r => r.json())
    .then(resp => {
        if (resp.success) {
            alert('Foto de servicio actualizada exitosamente');
            cargarDetalles(); // Recargar detalles para mostrar cambios
        } else {
            alert('Error al actualizar: ' + (resp.message || 'Error desconocido'));
        }
    })
    .catch(error => {
        alert('Error de conexión: ' + error.message);
    });
}

document.addEventListener('DOMContentLoaded', cargarDetalles);