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
    <title>Detalles del Comentario</title>
    <link rel="stylesheet" href="../../Estilos/styleCrud.css">
    <link rel="stylesheet" href="../../Estilos/styleGlobal.css">
</head>
<body>
    <!--header con el menu-->
    <?php include '../../Partial/Vista/vtaMenu.html';//cargamos el header de la pagina?>

    <main>
        <div><h2>Comentarios</h2></div>
        <div>                  
            <form class="formulario-base frmDetalles">
                <input type="hidden" name="idComentarios" id="comentarioId">
                
                <label for="correo">Correo:</label>
                <input type="text" name="txtCorreo" id="correo" readonly>

                <label for="fechaHora">Fecha y Hora:</label>
                <input type="datetime-local" name="DateTime" id="fechaHora" readonly>

                <!--<label for="correo">Fecha y Hora:</label>
                <input type="text" name="txtDateTime" id="fechaHora" readonly>-->

                <label for="descripcion">Descripción:</label>
                <textarea name="atxtDescripcion" id="descripcion" readonly></textarea>

                <div class="contenedor-botones">
                    <a href="vtaComentarios.php" class="btn btn-volver">Volver</a>
                </div>
            </form>
        </div>
    </main>

    <script src="../Js/ajxDetallesComentarios.js"></script>
    <?php include '../../Partial/Vista/vtaFooter.html';//cargamos el header de la pagina?>
</body>
</html>

