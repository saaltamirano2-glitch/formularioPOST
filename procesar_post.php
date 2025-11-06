<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos Recibidos - Método POST</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff3e0;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            background-color: #ef6c00;
            color: white;
            padding: 15px;
        }
        table {
            width: 70%;
            margin: 30px auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #ffe0b2;
        }
        .center {
            text-align: center;
        }
    </style>
</head>
<body>

    <h1>Datos Recibidos (Método POST)</h1>

    <table>
        <tr><th>Campo</th><th>Valor</th></tr>
        <tr><td>Nombre del sitio turístico</td><td><?= htmlspecialchars($_POST["nombre"] ?? "") ?></td></tr>
        <tr><td>Descripción</td><td><?= htmlspecialchars($_POST["descripcion"] ?? "") ?></td></tr>
        <tr><td>Provincia</td><td><?= htmlspecialchars($_POST["provincia"] ?? "") ?></td></tr>
        <tr><td>Tipo de turismo</td><td><?= htmlspecialchars($_POST["tipo"] ?? "") ?></td></tr>
        <tr><td>Servicios disponibles</td>
            <td>
                <?php
                    if (isset($_POST["servicios"])) {
                        echo htmlspecialchars(implode(", ", $_POST["servicios"]));
                    } else {
                        echo "Ninguno";
                    }
                ?>
            </td>
        </tr>
        <tr><td>Correo de contacto</td><td><?= htmlspecialchars($_POST["correo"] ?? "") ?></td></tr>
        <tr><td>Fecha de registro</td><td><?= htmlspecialchars($_POST["fecha"] ?? "") ?></td></tr>
        <tr><td>Imagen cargada</td>
            <td>
                <?php
                    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] === UPLOAD_ERR_OK) {
                        $nombreArchivo = basename($_FILES["imagen"]["name"]);
                        $rutaDestino = "uploads/" . $nombreArchivo;

                        if (!is_dir("uploads")) {
                            mkdir("uploads", 0777, true);
                        }

                        move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaDestino);
                        echo "Imagen guardada: <a href='$rutaDestino' target='_blank'>$nombreArchivo</a>";
                    } else {
                        echo "No se cargó ninguna imagen.";
                    }
                ?>
            </td>
        </tr>
    </table>

    <p class="center">
        <a href="formulario_post.html">🔙 Volver al formulario POST</a>
    </p>

</body>
</html>
