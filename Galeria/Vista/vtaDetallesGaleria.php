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
    <title>Detalles de la Imagen</title>
</head>
<body>
<!--header con el menu-->
<?php include '../../Partial/Vista/vtaMenu.html';//cargamos el header de la pagina?>

<main>
    <div><h2>Detalles de la Imagen</h2></div>
    <div>                  
        <form class="formulario-base frmDetalles" enctype="multipart/form-data">
            <input type="hidden" name="idImagenGaleria" id="imagengaleriaId">
            
            <label for="nomimg">Nombre de la Foto:</label>
            <input type="text" name="txtNombreImg" id="nomimg" readonly>

            <label>Imagen Actual:</label>
            <div id="imagenActualContainer" class="contenedor-imagen"></div>

            <label for="imagenGaleria">Nueva Imagen (opcional):</label>
            <input type="file" name="imagenGaleria" id="imagenGaleria" accept="image/*">
            <small>Si sube una nueva imagen, el nombre de la foto se actualizará automáticamente<br>
            Solo se permiten archivos JPG, JPEG, GIF Y PNG</small>

            <div class="contenedor-botones">
                <button type="button" class="btn btn-primario" onclick="actualizarFotoServicio()">Actualizar</button>
                <a href="vtaGaleria.php" class="btn btn-volver">Volver</a>
            </div>
        </form>
    </div>
</main>

<script src="../Js/ajxDetallesGaleria.js"></script>
<?php include '../../Partial/Vista/vtaFooter.html';//cargamos el footer de la pagina?>
</body>
</html>