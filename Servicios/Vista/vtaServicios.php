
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
    <title>Servicios</title>

</head>
<body>
    
        <!--header con el menu-->
             <?php include '../../Partial/Vista/vtaMenu.html';//cargamos el header de la pagina?>
        
        <div class="divTitlePage">
            <h1>Servicios</h1>
        </div>

        <main class="MainPrincipalPage">
            <div class="ContenInfo"> 
                 <div class="divTitulo">
                    <h2>Tabla de Servicios</h2> 
                </div>
                <div class="aAgregar">
                    <a href="vtaAgregarServicio.php">Agregar</a>
                </div>
                
                <table id="serviciosTables">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Nombre del Servicio</th>
                            <th>Descripción del Servicio</th>
                            <th>Detalles</th>
                            <th>Edición </th>
                            <th>Eliminar</th>
                        </tr>
                    </thead>

                    <tbody id="ServiciosTable">
                    <!--cargaran aqui los datos del mediante js-->
                    </tbody>
                </table>
            </div>
        </main>  


<!--Footer-->
<?php include '../../Partial/Vista/vtaFooter.html';//cargamos el header de la pagina?>

<script src="../Js/ajxCargarServicio.js">//cargar recuerdos</script>
</body>
</html>