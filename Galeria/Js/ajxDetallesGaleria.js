function cargarDetalles(){
    const params = new URLSearchParams(window.location.search);
    const id = params.get('idGaleria');
    
    if (!id) {
        alert('ID no especificado');
        return;
    }

    fetch(`../controlador/cntGaleriaController.php?action=get&idGaleria=${id}`)
        .then(r => r.json())
        .then(d => {
            if (!d.success) { 
                alert('No encontrado'); 
                return; 
            }
            const u = d.data;

            document.getElementById('imagengaleriaId').value = u.idGaleria;
            document.getElementById('nomimg').value = u.nomImg;

            // Mostrar imagen actual
            const imagenContainer = document.getElementById('imagenActualContainer');
            if (u.nomImg) {
                const img = document.createElement('img');
                img.src = '../assets/img/' + u.nomImg;
                img.alt = u.nomImg;
                img.classList.add('imagen-actual');
                img.onerror = function() {
                    imagenContainer.innerHTML = '<div class="sin-imagen">Imagen no encontrada</div>';
                };
                imagenContainer.innerHTML = '';
                imagenContainer.appendChild(img);
            } else {
                imagenContainer.innerHTML = '<div class="sin-imagen">Sin imagen</div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al cargar los detalles');
        });
}

// Función para actualizar foto servicio
function actualizarFotoServicio() {
    const id = document.getElementById('imagengaleriaId').value;
    const imagenInput = document.getElementById('imagenGaleria');
    const nomFotoActual = document.getElementById('nomimg').value;

    const fd = new FormData();
    fd.append('action', 'update');
    fd.append('idGaleria', id);
    
    // Solo enviar el nombre de la foto si no se sube una nueva imagen
    if (!imagenInput.files[0]) {
        fd.append('nomImg', nomFotoActual);
    }
    
    if (imagenInput.files[0]) {
        fd.append('imagenGaleria', imagenInput.files[0]);
    }

    fetch('../controlador/cntGaleriaController.php', {
        method: 'POST',
        body: fd
    })
    .then(r => r.json())
    .then(resp => {
        if (resp.success) {
            alert('Imagen de la Galeria actualizada exitosamente');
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