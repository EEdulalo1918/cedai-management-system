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
    <title>Detalles del Aviso</title>
    <link rel="stylesheet" href="../../Estilos/styleCrud.css">
    <link rel="stylesheet" href="../../Estilos/styleGlobal.css">
</head>
<body>
    <!--header con el menu-->
    <?php include '../../Partial/Vista/vtaMenu.html';//cargamos el header de la pagina?>

    <main>
        <div><h2>Aviso</h2></div>
        <div>                  
            <!-- Contenedor para la imagen -->
            <div class="contenedor-imagen">
                <img id="imagenAvisos" src="" alt="Imagen del Aviso">
            </div>
            
            <form class="formulario-base frmDetalles">
                <input type="hidden" name="idAviso" id="avisoId">
                
                <label for="titulo">Titulo:</label>
                <input type="text" name="txtTitulo" id="titulo" readonly>
                
                <label for="descripcion">Descripción:</label>
                <textarea name="atxtDescripcion" id="descripcion" readonly></textarea>
                
                <label for="fechaHora">Fecha y Hora:</label>
                <input name="DateTime" type="datetime-local" id="fechaHora" readonly>
                
                <label for="estado">Estado:</label>
                <select name="txtEstado" id="estado" disabled>
                    <option value="Activo">Activo</option>
                    <option value="Inactivo">Inactivo</option>
                    <option value="Otro">Otro</option>
                </select>
                
                <div class="contenedor-botones">
                    <a class="btn btn-volver" href="vtaAvisos.php">Volver</a>
                </div>
            </form>
        </div>
    </main>

    <script src="../Js/ajxDetallesAviso.js"></script>
    <?php include '../../Partial/Vista/vtaFooter.html';//cargamos el footer de la pagina?>
</body>
</html>