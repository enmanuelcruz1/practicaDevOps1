<?php
include 'db.php';

//include './templates/navbar.php';
include 'navbar.php';


$query = "SELECT * FROM titulos";
$stmt = $pdo->query($query);
$libros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Libros</title>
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
        <h1 class="text-center mb-5">Listado de Libros</h1>

        <div class="row">
            <?php foreach ($libros as $libro): ?>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($libro['titulo']) ?></h5>
                            <p class="card-text"><strong>Tipo:</strong> <?= htmlspecialchars($libro['tipo']) ?></p>
                            <p class="card-text"><strong>Precio:</strong> $<?= number_format($libro['precio'], 2) ?></p>
                            <p class="card-text"><strong>Avance:</strong> <?= number_format($libro['avance'], 2) ?>%</p>
                            <p class="card-text"><strong>Total Ventas:</strong> <?= $libro['total_ventas'] ?></p>
                            <p class="card-text"><strong>Notas:</strong> <?= htmlspecialchars($libro['notas']) ?></p>
                            <p class="card-text"><strong>Fecha de Publicación:</strong> <?= date('d/m/Y', strtotime($libro['fecha_pub'])) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
