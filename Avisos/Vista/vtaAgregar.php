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
    <title>Agregar Aviso</title>
    <link rel="stylesheet" href="../../Estilos/styleCrud.css">
    <link rel="stylesheet" href="../../Estilos/styleGlobal.css">
</head>
<body>
    <!--header con el menu-->
    <?php include '../../Partial/Vista/vtaMenu.html';//cargamos el header de la pagina?>

    <main>
        
        <div><h2>Agregar Aviso</h2></div>
        
        <form id="formAgregarAvisos" enctype="multipart/form-data">

            <label for="txtTitulo">Titulo:</label>
            <input type="text" id="txtTitulo" name="txtTitulo" required>

            <label for="atxtDescripcion">Descripción:</label>
            <textarea id="atxtDescripcion" name="atxtDescripcion" required></textarea>

            <label for="DateTime">Fecha y Hora:</label>
            <input id="DateTime" name="DateTime" type="datetime-local">

            <label for="txtEstado">Estado:</label>
            <select id="txtEstado" name="txtEstado">
                <option value="Activo">Activo</option>
                <option value="Inactivo">Inactivo</option>
                <option value="Otro">Otro</option>
            </select>

            <label for="imagen">Imagen:</label>
            <input type="file" id="imagen" name="imagen" accept=".jpg,.jpeg,.png,.gif" required>
            <small>Solo se permiten archivos JPG, JPEG, GIF Y PNG</small>

            <button type="submit" class="btn btn-primario">Guardar</button>
            <button class="btn btn-secundario"><a href="vtaAvisos.php">Cancelar</a></button>
            
        </form>
        
        <div id="mensaje"></div>
    </main>


    <script src="../Js/ajxAgregrarAviso.js">//agregar usuario</script>
    <?php include '../../Partial/Vista/vtaFooter.html';//cargamos el footer de la pagina?>
</body>
</html>