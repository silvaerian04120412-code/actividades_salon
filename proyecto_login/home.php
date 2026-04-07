<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="styles.css">
    <title>Home</title>
</head>
<body>

<h1>Hello world, <?php echo $_SESSION["usuario"]; ?> </h1>

<a href="logout.php">Cerrar sesión</a>

</body>
</html>