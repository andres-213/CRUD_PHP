<?php
require_once "conexion.php";

// Consulta para listar perfiles
$sql = "SELECT * FROM perfiles ORDER BY id DESC";
$stmt = $conexion->prepare($sql);
$stmt->execute();
$perfiles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Perfiles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f4f6f9;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .btn-add {
            background: #007bff;
            color: white;
            padding: 10px 14px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-add:hover {
            background: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #343a40;
            color: white;
        }

        th, td {
            padding: 12px;
            font-size: 14px;
            text-align: left;
        }

        tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        tbody tr:hover {
            background: #e9ecef;
        }

        .actions a {
            margin-right: 6px;
            padding: 6px 10px;
            font-size: 13px;
            border-radius: 4px;
            text-decoration: none;
            color: white;
        }

        .edit {
            background: #28a745;
        }

        .edit:hover {
            background: #218838;
        }

        .delete {
            background: #dc3545;
        }

        .delete:hover {
            background: #c82333;
        }

        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            font-size: 14px;
        }

        .success {
            background: #d4edda;
            color: #155724;
        }

        .danger {
            background: #f8d7da;
            color: #721c24;
        }
    </style>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Listado de Perfiles</h3>
        <a href="crear.php" class="btn btn-primary">+ Crear perfil</a>
    </div>

    <?php if (isset($_GET["msg"])): ?>
        <?php if ($_GET["msg"] == "creado"): ?>
            <div class="alert alert-success">Perfil creado correctamente</div>
        <?php elseif ($_GET["msg"] == "editado"): ?>
            <div class="alert alert-info">Perfil actualizado correctamente</div>
        <?php elseif ($_GET["msg"] == "eliminado"): ?>
            <div class="alert alert-danger">Perfil eliminado correctamente</div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (count($perfiles) > 0): ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($perfiles as $perfil): ?>
                        <tr>
                            <td><?= $perfil["id"] ?></td>
                            <td><?= $perfil["nombre"] ?></td>
                            <td><?= $perfil["email"] ?></td>
                            <td><?= $perfil["telefono"] ?></td>
                            <td class="text-center">
                                <a href="editar.php?id=<?= $perfil["id"] ?>" class="btn btn-sm btn-success">Editar</a>
                                <a href="eliminar.php?id=<?= $perfil["id"] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('¿Seguro que deseas eliminar este perfil?')">
                                   Eliminar
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">No hay registros aún.</div>
    <?php endif; ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
