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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avisos</title>
    <link rel="stylesheet" href="../../Estilos/styleIMG.css">
    <link rel="stylesheet" href="../../Estilos/styleGlobal.css">

</head>
<body>
    
        <!--header con el menu-->
        <?php include '../../Partial/Vista/vtaMenu.html';//cargamos el header de la pagina?>
        
        <div class="divTitlePage">
            <h1>Avisos</h1>
        </div>

        <main class="MainPrincipalPage">
            <div class="ContenInfo">
                    <div class="divTitulo">
                        <h2>Tabla de Avisos</h2> 
                    </div>
                    <div class="aAgregar">
                        <a href="vtaAgregar.php">Agregar</a>
                    </div>

                <table id="recuerdosTables">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Titulo</th>
                            <th>Estado</th>
                            <th>Imagen</th>
                            <th>Detalles</th>
                            <th>Edición </th>
                            <th>Eliminar</th>
                        </tr>
                    </thead>

                    <tbody id="AvisosTable">
                    <!--cargaran aqui los datos del mediante js-->
                    </tbody>
                </table>
            </div>
        </main>  


<!--Footer-->
<?php include '../../Partial/Vista/vtaFooter.html';//cargamos el footer de la pagina?>
<script src="../Js/ajxCargarAviso.js">//cargar recuerdos</script>
</body>
</html>