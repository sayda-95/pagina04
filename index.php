<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Formulario</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body> 
   
    <form method="post" autocomplete="off" id="principal">
        <h2>Bienvenido</h2>
        
        <div class="grupoInput">
            <div class="conteiner_input">
                <input type="text" name="nombre" placeholder="Nombre">
                <i class="fa-solid fa-user"></i>
            </div>

            <div class="conteiner_input">
                <input type="password" name="contrasena" placeholder="Contraseña">
                <i class="fa-solid fa-lock"></i>
            </div>

            <div class="conteiner_input">
                <input type="email" name="correo" placeholder="Correo">
                <i class="fa-solid fa-envelope"></i>
            </div>

            <div class="conteiner_input">
                <input type="tel" name="telefono" placeholder="Telefono">
                <i class="fa-solid fa-phone"></i>
            </div>

            <a href="#">Terminos y condiciones</a>
            <input type="submit" name="send" class="btn" value="Enviar">

        </div>
    </form>
   
    
    <?php
        include("send.php");
    ?>
</body>
</html>
<script src="funciones.js" ></script>