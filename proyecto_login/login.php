<?php
session_start();
require "db.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = $_POST["correo"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE correo='$correo'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {
        $user = $resultado->fetch_assoc();

        if (password_verify($password, $user["password"])) {
            $_SESSION["usuario"] = $user["nombre"];
            header("Location: home.php");
            exit;
        } else {
            $mensaje = "Contraseña incorrecta.";
        }
    } else {
        $mensaje = "El correo no está registrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="styles.css">
    <title>Login</title>
</head>
<body>



<form method="POST">
    <h2>Iniciar sesión</h2>
    <input type="email" name="correo" placeholder="Correo" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <button type="submit">Acceder</button>
    <a class="crear_cuenta" href="register.php">Crear cuenta</a>
    <p class="msg"><?php echo $mensaje; ?></p>
    
<?php if (isset($_GET["registro"])) : ?>
    <p class="ok">Registro exitoso. Ahora inicia sesión.</p>
<?php endif; ?>

</form>



</body>
</html>