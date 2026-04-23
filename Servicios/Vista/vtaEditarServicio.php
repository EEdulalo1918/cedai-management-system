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
    <title>Editar Servicio</title>
    <link rel="stylesheet" href="../../Estilos/styleCrud.css">
    <link rel="stylesheet" href="../../Estilos/styleGlobal.css">
</head>
<body>
    <!--header con el menu-->
    <?php include '../../Partial/Vista/vtaMenu.html';//cargamos el header de la pagina?>

    <main>
        <div>
            <h2>Editar Servicio</h2> 
        </div>

        <!--Formulario para mostrar y editar el Servicio-->
        <form id="formEditarServicio" class="formulario-base" enctype="multipart/form-data">
            <input type="hidden" name="idServicio" id="servicioId">

            <label for="nombreServicio">Nombre del Servicio:</label>
            <input type="text" name="txtNombreSvc" id="nombreServicio">

            <label for="descripcion">Descripción del Servicio:</label>
            <textarea name="atxtDescripcion" id="descripcion"></textarea>

            <div class="contenedor-botones">
                <button type="submit" class="btn btn-primario">Actualizar</button>
                <a href="vtaServicios.php" class="btn btn-secundario">Cancelar</a>
            </div>
        </form>
        
        <div id="mensaje"></div>
    </main>

    <!--llamada a los scrips con la información-->
    <script src="../Js/ajxEditarServicio.js"></script>
    <?php include '../../Partial/Vista/vtaFooter.html';//cargamos el header de la pagina?>
</body>
</html>