<?php
require "db.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    $nombre = trim($_POST["nombre"]);
    $apellido = trim($_POST["apellido"]);
    $telefono = trim($_POST["telefono"]);
    $correo = trim($_POST["correo"]);
    $password = trim($_POST["password"]);
    $confirmar = trim($_POST["confirmar"]);

    if (!preg_match('/^[\p{L}]+$/u', $nombre)) {
        $mensaje = "El nombre solo puede contener letras.";
    }

    elseif (!preg_match('/^[\p{L}]+$/u', $apellido)) {
        $mensaje = "El apellido solo puede contener letras.";
    }

    elseif (!preg_match('/^[0-9]+$/', $telefono)) {
        $mensaje = "El teléfono solo puede contener números.";
    }

    elseif (!preg_match('/^[A-Za-z0-9._%+-]+@(gmail|hotmail|outlook|yahoo)\.com$/i', $correo)) {
        $mensaje = "El correo debe ser Gmail, Hotmail, Outlook o Yahoo y sin acentos.";
    }

    elseif (!preg_match('/^.{6,20}$/', $password)) {
        $mensaje = "La contraseña debe tener entre 6 y 20 caracteres.";
    }

    elseif ($password !== $confirmar) {
        $mensaje = "Las contraseñas no coinciden.";
    }

    else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (nombre, apellido, telefono, correo, password)
                VALUES ('$nombre', '$apellido', '$telefono', '$correo', '$passwordHash')";

        if ($conexion->query($sql)) {
            header("Location: login.php?registro=ok");
            exit;
        } else {
            $mensaje = "El correo ya está registrado.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="styles.css">
    <title>Registrarse</title>
</head>
<body>

<form class="registro" method="POST">
    <h2>Crear cuenta</h2>

    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="text" name="apellido" placeholder="Apellido" required>
    <input type="text" name="telefono" placeholder="Teléfono" required>
    <input type="email" name="correo" placeholder="Correo electrónico" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <input type="password" name="confirmar" placeholder="Confirmar contraseña" required>

    <button type="submit">Registrarse</button>

    <a href="login.php">Volver al login</a>

    <p class="msg"><?php echo $mensaje; ?></p>
</form>

</body>
</html>