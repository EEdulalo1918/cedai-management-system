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
    <title>Galeria</title>
    <link rel="stylesheet" href="../../Estilos/styleIMG.css">
    <link rel="stylesheet" href="../../Estilos/styleGlobal.css">
</head>
<body>
<!--header con el menu-->
<?php include '../../Partial/Vista/vtaMenu.html';//cargamos el header de la pagina?>

<div class="divTitlePage">
    <h1>Galeria</h1>
</div>

<main class="MainPrincipalPage">


    

    <div class="ContenInfo">
        <div class="divTitulo">
            <h2>Tabla de Galeria</h2>
        </div>

        <!-- Formulario para crear nueva foto servicio -->
    <div id ="formAgregar" class="oculto">
        <fieldset class="ContentFormulario"><legend class="NomSection">Agregar Nueva Imagen a Galeria</legend><form id="formCrear" class="frmCrear" enctype="multipart/form-data">

                
                <fieldset><legend>Imagen</legend>
                <input type="file" id="fileImagen" name="imagenGaleria" accept="image/*" required></fieldset>
    
                <button id ="FormOcultar" class="btnAgregarRegistro"  type="button" onclick="crearFotoServicio()">Agregar</button>

             </form></fieldset>
            
    </div>
    
    <div>
        <button id="btnMostrar" class="btnAgregar" type="button">Agregar</button>
    </div>


        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nombre de la Imagen</th>
                    <th>Imagen</th>
                    <th>Detalles</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="GaleriaTableBody">
                <!-- Los datos se cargan aquí -->
            </tbody>
        </table>
    </div>
</main>

<!--footer con el menu-->
<?php include '../../Partial/Vista/vtaFooter.html';//cargamos el header de la pagina?>

<script src="../Js/ajxCargarGaleria.js"></script>
<script src="../Js/ajxMostrarFrm.js"></script>
</body>
</html>