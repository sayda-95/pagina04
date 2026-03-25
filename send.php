<?php
include("conexion.php");

if(isset($_POST['send'])){
    
    if(
        strlen($_POST['nombre']) >= 1 &&
        strlen($_POST['contrasena']) >= 1 &&
        strlen($_POST['correo']) >= 1 &&
        strlen($_POST['telefono']) >= 1
    ){
        $nombre = trim($_POST['nombre']); 
        $contrasena = trim($_POST['contrasena']); 
        $correo = trim($_POST['correo']); 
        $telefono = trim($_POST['telefono']);

        date_default_timezone_set("America/Lima");

        $fecha = date("Y-m-d");   // 👈 CORREGIDO
        $hora = date("H:i:s");   // 👈 CORREGIDO

        $consulta = "INSERT INTO datos (nombre, contrasena, correo, telefono, fecha, hora) 
        VALUES ('$nombre', '$contrasena', '$correo', '$telefono', '$fecha', '$hora')";

        $resultado = mysqli_query($conexion, $consulta);

        if($resultado){
            ?>
            <h3 class="success">Formulario enviado con exito</h3>
            <?php
        } else {
            ?>
            <h3 class="error">Ocurrio un error</h3>
            <?php
        }

    } else {
        ?>
        <h3 class="error">Llena todos los campos</h3>
        <?php
    }
}
?>