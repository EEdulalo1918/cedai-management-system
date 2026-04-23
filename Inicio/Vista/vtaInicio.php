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
    <link rel="stylesheet" href="../../Estilos/styleHome.css">
    <title>Document</title>
</head>
<?php include '../../Partial/Vista/vtaMenu.html';//cargamos el header de la pagina?>
<body>

    <div class="divTitlePage HomeTitle">
        <h1>Inicio</h1>
    </div>


    <main class="MainPrincipalPage">
        
        <div class="card-group">
            <div class="card">
                <img src="https://foroalfa.org/imagenes/ilustraciones/3666.jpg" alt="">
                <div class="layer"></div>
                <div class="info">
                    <h2>Preguntas</h2>
                    <p> Preguntas frecuentes por parte de los estudiantes y egresados.</p>
                    <button><a href="https://uaeh.edu.mx/fotografia_online?c=fotosOnline&a=faq">Ver mas...</a></button>
                </div>
            </div>
            <div class="card">
                <img src="https://mexicandemocracy.org/wp-content/uploads/2022/03/L_1_Color.png" alt="">
                <div class="layer"></div>
                <div class="info">
                    <h2>Tramites</h2>
                    <p>Conoce los procesos que puedes tramitar</p>
                    <button><a href="https://uaeh.edu.mx/fotografia_online/">Ver mas...</a></button>
                </div>                
            </div>
            <div class="card">
                <img src="https://pbs.twimg.com/media/G_s2FeMWQAEnV8H.jpg" alt="">
                <div class="layer"></div>
                <div class="info">
                    <h2>Credencial</h2>
                    <p>Conece más acerca de los beneficios al obtener tu credencial y acerca de ella.</p>
                    <button><a href="https://uaeh.edu.mx/garceta/2018/agosto/credencial.html">Ver mas..</a></button>
                </div>                
            </div>
    </div>

    </main>

    <?php include '../../Partial/Vista/vtaFooter.html';//cargamos el header de la pagina?>
</body>
</html>