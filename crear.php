<?php
require_once "conexion.php";

$errores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Limpiar datos
    $nombre   = trim($_POST["nombre"]);
    $email    = trim($_POST["email"]);
    $telefono = trim($_POST["telefono"]);

    // VALIDACIONES

    // Nombre: solo letras y espacios
    if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/", $nombre)) {
        $errores[] = "El nombre solo debe contener letras y espacios.";
    }

    // Email válido
  $errores = [];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El correo electrónico no es válido.";
}

if (empty($errores)) {
    // 👉 AQUÍ se guarda en la base de datos
    $sql = "INSERT INTO perfiles (email) VALUES (:email)";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(":email", $email);
    $stmt->execute();
} else {
    // 👉 Mostrar errores
    foreach ($errores as $error) {
        echo $error . "<br>";
    }
}

    // Teléfono: solo números
    if (!empty($telefono) && !preg_match("/^[0-9]+$/", $telefono)) {
        $errores[] = "El teléfono solo debe contener números.";
    }

    // INSERT solo si no hay errores
    if (empty($errores)) {

        $sql = "INSERT INTO perfiles (nombre, email, telefono)
                VALUES (:nombre, :email, :telefono)";

        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":telefono", $telefono);
        $stmt->execute();

        header("Location: index.php?msg=creado");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: #ffffff;
            width: 380px;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        label {
            font-size: 14px;
            color: #555;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        input:focus {
            border-color: #007bff;
            outline: none;
        }

        button {
            width: 100%;
            background: #007bff;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .back {
            text-align: center;
            margin-top: 15px;
        }

        .back a {
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }

        .back a:hover {
            text-decoration: underline;
        }
    </style>
<body class="bg-light">

<div class="container min-vh-100 d-flex justify-content-center align-items-center">
    <div class="row w-100 justify-content-center">
        <div class="col-md-5 col-lg-4">

            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title text-center mb-4">Crear nuevo perfil</h4>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control">
                        </div>

                        <div class="d-flex gap-2">
                            <a href="index.php" class="btn btn-secondary w-50">Volver</a>
                            <button type="submit" class="btn btn-primary w-50">Guardar</button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
