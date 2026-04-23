// Cargar fotos servicios
function cargarFotosServicios() {
    fetch('../controlador/cntGaleriaController.php?action=list')
        .then(r => r.json())
        .then(data => {
            if (!data.success) {
                alert('Error al cargar datos');
                return;
            }

            const tbody = document.getElementById('GaleriaTableBody');
            tbody.innerHTML = '';

            data.data.forEach(u => {
                const tr = document.createElement('tr');

                // ID
                const tdId = document.createElement('td');
                tdId.textContent = u.idGaleria;
                tr.appendChild(tdId);

                // Nombre de la foto
                const tdNomImg = document.createElement('td');
                tdNomImg.textContent = u.nomImg;
                tr.appendChild(tdNomImg);

                // Imagen
                const tdImagen = document.createElement('td');
                if (u.nomImg) {
                    const img = document.createElement('img');
                    img.src = '../assets/img/' + u.nomImg;
                    img.alt = u.nomImg;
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


                // Detalles
                const tdDetalles = document.createElement('td');
                const aDetalles = document.createElement('a');
                aDetalles.classList.add('aEdit');
                aDetalles.href = `vtaDetallesGaleria.php?idGaleria=${u.idGaleria}`;
                aDetalles.textContent = 'Ver más..';
                tdDetalles.appendChild(aDetalles);
                tr.appendChild(tdDetalles);

                // Eliminar
                const tdEliminar = document.createElement('td');
                const btnEliminar = document.createElement('button');
                btnEliminar.classList.add('btnDelete');
                btnEliminar.dataset.id = u.idGaleria;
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
                    fd.append('idGaleria', id);

                    fetch('../controlador/cntGaleriaController.php', { 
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
    const imagenInput = document.getElementById('fileImagen');
    
    if (!imagenInput.files[0]) {
        alert('Por favor complete todos los campos');
        return;
    }

    const fd = new FormData();
    fd.append('action', 'create');
    fd.append('imagenGaleria', imagenInput.files[0]);

    fetch('../controlador/cntGaleriaController.php', {
        method: 'POST',
        body: fd
    })
    .then(r => r.json())
    .then(resp => {
        if (resp.success) {
            alert('registro creado exitosamente');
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

document.addEventListener('DOMContentLoaded', cargarFotosServicios);