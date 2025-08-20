<?php

$errores = "";
$nombre = "";
$correo = "";
$mensaje = "";
$enviado = false;

if (isset($_POST["submit"])) {
    $nombre = $_POST["nombre"] ?? '';
    $correo = $_POST["correo"] ?? '';
    $mensaje = $_POST["mensaje"] ?? '';

    if (empty($nombre)) {
        $errores .= "Por favor agrega un nombre <br>";
    } else {
        $nombre = filter_var($nombre, FILTER_SANITIZE_STRING);
    }

    if (empty($correo)) {
        $errores .= "Por favor agrega un correo <br>";
    } else {
        $correo = filter_var($correo, FILTER_SANITIZE_EMAIL);
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $errores .= "Por favor ingresa un correo valido <br>";
        }
    }

    if (empty($mensaje)) {
        $errores .= "Por favor ingresa un mensaje <br>";
    } else {
        $mensaje = filter_var($mensaje, FILTER_SANITIZE_STRING);
    }

    if (empty($errores)) {
        $enviado = true;
        // Aquí podrías agregar código para enviar el correo real si lo deseas,
        // por ejemplo, usando mail() de PHP, pero por ahora solo mostramos el mensaje de éxito.
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Contacto</title>
    <style>
        body {
            background-color: #f0f0f0;
            font-family: Arial, sans-serif;
        }
        form {
            width: 300px;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            border: 1px solid #ddd;
            border-top: 3px solid #6c63ff;
            border-radius: 5px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #666;
        }
        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 3px;
            box-sizing: border-box;
        }
        textarea {
            height: 100px;
        }
        .error {
            color: red;
            margin-bottom: 15px;
        }
        .success {
            color: green;
            margin-bottom: 15px;
        }
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #ff7733;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #e66a2a;
        }
    </style>
</head>
<body>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" placeholder="Nombre">

        <label>Correo:</label>
        <input type="text" name="correo" value="<?php echo htmlspecialchars($correo); ?>" placeholder="Correo">

        <label>Mensaje:</label>
        <textarea name="mensaje" placeholder="Mensaje"><?php echo htmlspecialchars($mensaje); ?></textarea>

        <?php if (!empty($errores)): ?>
            <div class="error"><?php echo $errores; ?></div>
        <?php endif; ?>

        <?php if ($enviado): ?>
            <div class="success">Enviado correctamente</div>
        <?php endif; ?>

        <input type="submit" name="submit" value="Enviar Correo">
    </form>
</body>
</html>