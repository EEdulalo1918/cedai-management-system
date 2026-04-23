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


?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Servicio</title>
    <link rel="stylesheet" href="../../Estilos/styleCrud.css">
    <link rel="stylesheet" href="../../Estilos/styleGlobal.css">
</head>
<body>
    <!--header con el menu-->
    <?php include '../../Partial/Vista/vtaMenu.html';//cargamos el header de la pagina?>

    <main>
        <div><h2>Agregar Servicio</h2></div>
        
        <form id="formAgregarServicio" class="formulario-base" enctype="multipart/form-data">
            <label for="txtNombreSvc">Nombre del Servicio:</label>
            <input type="text" name="txtNombreSvc" id="txtNombreSvc" required>

            <label for="atxtDescripcion">Descripción del Servicio:</label>
            <textarea name="atxtDescripcion" id="atxtDescripcion" required></textarea>

            <div class="contenedor-botones">
                <button type="submit" class="btn btn-primario">Guardar</button>
                <a href="vtaServicios.php" class="btn btn-secundario">Cancelar</a>
            </div>
        </form>
        
        <div id="mensaje"></div>
    </main>

    <script src="../Js/ajxAgregrarServicio.js">//agregar usuario</script>
    <?php include '../../Partial/Vista/vtaFooter.html';//cargamos el header de la pagina?>
</body>
</html>