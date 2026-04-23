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
    <title>Editar Aviso</title>
    <link rel="stylesheet" href="../../Estilos/styleCrud.css">
    <link rel="stylesheet" href="../../Estilos/styleGlobal.css">
</head>
<body>
    <!--header con el menu-->
    <?php include '../../Partial/Vista/vtaMenu.html';//cargamos el header de la pagina?>

    <main>
        <div>
            <h2>Editar Aviso</h2> 
        </div>

        <!-- Contenedor para la imagen -->
        <div class="contenedor-imagen">
            <img id="imagenAvisos" src="" alt="Imagen del Aviso">
        </div>

        <!--Formulario para mostrar y editar el Aviso-->
        <form id="formEditarAviso" class="formulario-base" enctype="multipart/form-data">
            <input type="hidden" name="idAviso" id="avisoId">

            <label for="titulo">Titulo:</label>
            <input type="text" name="txtTitulo" id="titulo">
            
            <label for="descripcion">Descripción:</label>
            <textarea name="atxtDescripcion" id="descripcion"></textarea>
            
            <label for="fechaHora">Fecha y Hora:</label>
            <input name="DateTime" type="datetime-local" id="fechaHora">
            
            <label for="estado">Estado:</label>
            <select name="txtEstado" id="estado" required>
                <option value="Activo">Activo</option>
                <option value="Inactivo">Inactivo</option>
                <option value="Otro">Otro</option>
            </select>
            
            <label for="imagen">Imagen (solo en caso de que no tenga una o si desea cambiarla)</label>
            <input type="file" name="imagen" id="imagen" accept=".jpg,.jpeg,.png,.gif">
            <small>Solo se permiten archivos JPG, JPEG, PNG y GIF</small>
            
            <div class="contenedor-botones">
                <button type="submit" class="btn btn-primario">Actualizar</button>
                <a class="btn btn-secundario" href="vtaAvisos.php">Cancelar</a>
            </div>
        </form>
        
        <div id="mensaje"></div>
    </main>

    <!--llamada a los scrips con la información-->
    <script src="../Js/ajxEditarAviso.js"></script>
    <?php include '../../Partial/Vista/vtaFooter.html';//cargamos el footer de la pagina?>
</body>
</html>
