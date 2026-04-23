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
    <link rel="stylesheet" href="../../Estilos/styleGlobal.css">
    <title>Comentarios</title>
</head>

<body>
<!--header con el menu-->
<?php include '../../Partial/Vista/vtaMenu.html';//cargamos el header de la pagina?>

        <div class="divTitlePage">
            <h1>Comentarios</h1>
        </div>

        <main class="MainPrincipalPage">
        <div class="ContenInfo">

            <div class="divTitulo">
                <h2>Tabla de Comentarios</h2>         
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Descripción</th>
                        <th>Correo</th>
                        <th>Detalles</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
    
                <tbody id="comentariosTableBody">
                    <!--cargamos los cometarios registrados-->
                </tbody>
            </table>
        </div>
    </main>


<!--footer con el menu-->
<?php include '../../Partial/Vista/vtaFooter.html';//cargamos el header de la pagina?>
<script src="../Js/ajxCargarComentarios.js"></script>
</body>
</html>