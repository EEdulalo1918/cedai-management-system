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
    <link rel="stylesheet" href="../../Estilos/styleIMG.css">
    <link rel="stylesheet" href="../../Estilos/styleGlobal.css">
    <title>Fotos Servicio</title>

</head>
<body>
<!--header con el menu-->
<?php include '../../Partial/Vista/vtaMenu.html';//cargamos el header de la pagina?>

<div class="divTitlePage">
    <h1>Fotos Servicio</h1>
</div>

<main class="MainPrincipalPage">


    <div class="ContenInfo">

        <div class="divTitulo">
            <h2>Tabla de Fotos Servicios</h2>
        </div>

        <!-- Formulario para crear nueva foto servicio -->
        <div id="formAgregar" class="oculto ">
            <fieldset class="ContentFormulario"><legend class="NomSection">Agregar Nueva Foto de Servicio</legend >
            <form id="formCrear" class="frmCrear" enctype="multipart/form-data">
                <fieldset><legend>Imagen</legend>
                <input type="file" id="fileImagen" name="imagenFoto" accept="image/*" required></fieldset>

                <fieldset><legend>Tipo de Servicio</legend><select id="selectServicio" name="idservicio" required>
                     <option value="">Seleccione un servicio</option>
                </select></fieldset>
                
            
                <button id ="FormOcultar" class="btnAgregarRegistro" type="button" onclick="crearFotoServicio()">Agregar</button>
            </form></fieldset>
            
            
        </div>

        <div>
            <button id="btnMostrar" type="button" class="btnAgregar">Agregar</button>
        </div>


        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nombre de la Foto</th>
                    <th>Imagen</th>
                    <th>Servicio Asociado</th>
                    <th>Detalles</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="FotosServicioTableBody">
                <!-- Los datos se cargan aquí -->
            </tbody>
        </table>
    </div>
</main>

<!--footer con el menu-->
<?php include '../../Partial/Vista/vtaFooter.html';//cargamos el header de la pagina?>

<script src="../Js/ajxCargarFotosServicio.js"></script>
<script src="../Js/ajxMostrarFrm.js"></script>
</body>
</html>