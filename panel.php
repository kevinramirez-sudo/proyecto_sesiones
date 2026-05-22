<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Panel</title>
</head>
<body>

<h1>
Bienvenido <?php echo $_SESSION['usuario']; ?>
</h1>

<a href="logout.php">
<button>Cerrar sesión</button>
</a>

</body>
</html>