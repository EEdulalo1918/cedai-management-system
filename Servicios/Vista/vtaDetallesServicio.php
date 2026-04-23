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
    <title>Detalles del Servicio</title>
    <link rel="stylesheet" href="../../Estilos/styleCrud.css">
    <link rel="stylesheet" href="../../Estilos/styleGlobal.css">
</head>
<body>
    <!--header con el menu-->
    <?php include '../../Partial/Vista/vtaMenu.html';//cargamos el header de la pagina?>

    <main>
        <div><h2>Servicio</h2></div>
        <div>                  
            <form class="formulario-base frmDetalles">
                <input type="hidden" name="idServicio" id="servicioId">
                
                <label for="nombreServicio">Nombre del Servicio:</label>
                <input type="text" name="txtNombreSvc" id="nombreServicio" readonly>

                <label for="descripcion">Descripción del Servicio:</label>
                <textarea name="atxtDescripcion" id="descripcion" readonly></textarea>

                <div class="contenedor-botones">
                    <a class="btn btn-volver" href="vtaServicios.php">Volver</a>
                </div>
            </form>
        </div>
    </main>

    <script src="../Js/ajxDetallesServicio.js"></script>
    <?php include '../../Partial/Vista/vtaFooter.html';//cargamos el header de la pagina?>
</body>
</html>