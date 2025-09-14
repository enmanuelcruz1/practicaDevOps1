<?php
include 'db.php';

//include './templates/navbar.php';

include 'navbar.php';

$query = "SELECT * FROM autores";
$stmt = $pdo->query($query);
$autores = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Autores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f4f4;
            padding: 20px;
        }
        .card {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1 class="text-center mb-5">Listado de Autores</h1>

        <div class="row">
            <?php foreach ($autores as $autor): ?>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($autor['nombre']) ?></h5>
                            <p class="card-text"><strong>País:</strong> <?= htmlspecialchars($autor['pais']) ?></p>
                            <p class="card-text"><strong>Fecha de Nacimiento:</strong> <?= date('d/m/Y', strtotime($autor['fecha_nacimiento'])) ?></p>
                            <p class="card-text"><strong>Biografía:</strong> <?= htmlspecialchars($autor['biografia']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
