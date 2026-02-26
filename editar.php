<?php
require_once "conexion.php";

$errores = [];

// Validar ID
if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$id = $_GET["id"];

// Obtener datos actuales
$sql = "SELECT * FROM perfiles WHERE id = :id";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(":id", $id);
$stmt->execute();
$perfil = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$perfil) {
    header("Location: index.php");
    exit;
}

// Procesar actualización
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre   = trim($_POST["nombre"]);
    $email    = trim($_POST["email"]);
    $telefono = trim($_POST["telefono"]);

    // VALIDACIONES

    // Nombre: solo letras y espacios
    if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/", $nombre)) {
        $errores[] = "El nombre solo debe contener letras y espacios.";
    }

    // Email válido
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico no es válido.";
    }

    // Teléfono: solo números
    if (!empty($telefono) && !preg_match("/^[0-9]+$/", $telefono)) {
        $errores[] = "El teléfono solo debe contener números.";
    }

    // UPDATE solo si no hay errores
    if (empty($errores)) {

        $sql = "UPDATE perfiles 
                SET nombre = :nombre, email = :email, telefono = :telefono 
                WHERE id = :id";

        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":telefono", $telefono);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        header("Location: index.php?msg=editado");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title mb-4 text-center">Editar perfil</h4>

                    <?php if (!empty($errores)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errores as $error): ?>
                                <div><?= $error ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text"
                                   name="nombre"
                                   class="form-control"
                                   value="<?= htmlspecialchars($nombre ?? $perfil["nombre"]) ?>"
                                   pattern="[A-Za-záéíóúÁÉÍÓÚñÑ ]+"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="<?= htmlspecialchars($email ?? $perfil["email"]) ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text"
                                   name="telefono"
                                   class="form-control"
                                   value="<?= htmlspecialchars($telefono ?? $perfil["telefono"]) ?>"
                                   pattern="[0-9]*">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">Volver</a>
                            <button type="submit" class="btn btn-success">Actualizar</button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
