<?php

    session_start();

    if(!isset($_SESSION['usuario'])){
        echo '
            <script>
            alert("Debes de Iniciar Sesion");
            window.location = "../../index.php";
            </script>
        ';
        session_destroy();
        die();
    }


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Estilos/styleCrud.css">
    <link rel="stylesheet" href="../../Estilos/styleGlobal.css">
    <title>Detalles de las Fotos</title>
</head>
<body>
<!--header con el menu-->
<?php include '../../Partial/Vista/vtaMenu.html';//cargamos el header de la pagina?>

<main>
    <div><h2>Detalles de la Foto Servicio</h2></div>
    <div>                  
        <form class="formulario-base frmDetalles" enctype="multipart/form-data">
            <input type="hidden" name="idFotoServicio" id="fotoservicioId">
            
            <label for="nomfto">Nombre de la Foto:</label>
            <input type="text" name="txtNombreFto" id="nomfto" readonly>

            <label>Foto Actual:</label>
            <div id="imagenActualContainer" class="contenedor-imagen"></div>

            <label for="imagenFoto">Nueva Foto (opcional):</label>
            <input type="file" name="imagenFoto" id="imagenFoto" accept="image/*">
            <small>Si sube una nueva imagen, el nombre de la foto se actualizará automáticamente<br>
            Solo se permiten archivos JPG, JPEG, GIF Y PNG</small>

            <label>Servicio Actual:</label>
            <div id="servicioActualContainer" class="servicio-actual"></div>

            <label for="nomserv">Cambiar Servicio:</label>
            <select name="txtNombreServ" id="nomserv" required>
                <optgroup label="Selecciona una Opción">
                    <!--<option value="">Seleccione un servicio</option>-->
                </optgroup>
            </select>

            <div class="contenedor-botones">
                <button type="button" class="btn btn-primario" onclick="actualizarFotoServicio()">Actualizar</button>
                <a href="vtaFotosServicio.php" class="btn btn-volver">Volver</a>
            </div>
        </form>
    </div>
</main>

<script src="../Js/ajxDetallesFotosServicio.js"></script>
<?php include '../../Partial/Vista/vtaFooter.html';//cargamos el footer de la pagina?>
</body>
</html>