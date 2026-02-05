  <?php 
  session_start();
   ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <link rel="stylesheet" href="indexcss.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
    <script src="validar.js"></script>
</head>
<body>
  <form action="validaruser.php" method="post" class= "formulario" onsubmit="return validar()">
      <h1> Iniciar sesión</h1>
      <?php 
         if(isset($_SESSION['error_login'])){
             echo $_SESSION['error_login'];
             unset($_SESSION['error_login']);

         }
       ?>
      <div class="contenedor">
      <div class="input-contenedor">
          <i class="fas fa-envelope icon"></i>
          <input type="text" placeholder="Usuario" name="usuario" id="usuario">
      </div>
      </div>
      <div class="contenedor">
     <div class="input-contenedor">
        <i class="fas fa-key icon"></i>
        <input type="password" placeholder="Contraseña" name="contrasenia" id="contrasenia">
    </div>
 </div>
      <input type="submit" value="Iniciar sesión" class="button">
  </form>
</body>
</html>