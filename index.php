<?php
session_start();

if(isset($_POST['ingresar'])){

    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    if($usuario == "admin" && $clave == "1234"){

        $_SESSION['usuario'] = $usuario;

        header("Location: panel.php");

    }else{
        echo "Datos incorrectos";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="contenedor">

<h2>Iniciar Sesión</h2>

<form method="POST">

<input type="text" name="usuario" placeholder="Usuario">

<input type="password" name="clave" placeholder="Contraseña">

<button type="submit" name="ingresar">
Ingresar
</button>

</form>

</div>

</body>
</html>