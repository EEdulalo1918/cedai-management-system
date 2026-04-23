<?php
        session_start();

        if(isset($_SESSION['usuario'])){
            header("location: Inicio/Vista/vtaInicio.php");
        }

?>

<!DOCTYPE html>
<html lang="en">
        <head>
              <meta charset="UTF-8">
              <meta http-equiv="X-UA-Compatible" content="IE=edge">
              <meta name="viewport" content="width=device-width, initial-scale=1.0">
              <title>Login y Registro</title>
              <link rel="stylesheet" href="Estilos/styleIndex.css">
                
        </head>
 <body>
      

          <div class="ContentCard">
           <!--contenbedor del formulario de login -->
            <div class="Card">
              <!--Login-->
              <form action="Inicio/modelos/modLogin.php" method="POST" class="FormularioLogin" id="formLogin">
                    <h2>Iniciar Sesión</h2>
                    <p>Si no tienes nombre de Usuario y Contraseña solicitalo con personal autorizado.</p>
                    <input type="text" placeholder="Nombre de Usuario" name="txtnomempleado" required>
                    <input type="password" placeholder="Contraseña" name="password" required>
                    <button class="btnLogin">Acceder</button>
              </form>
            </div>
          </div>  
   </main>

  </body>
</html>