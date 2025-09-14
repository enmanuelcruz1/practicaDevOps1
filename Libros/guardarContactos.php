<?php
include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger los datos del formulario
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $asunto = $_POST['asunto'];
    $comentario = $_POST['comentario'];

    $nombre = htmlspecialchars($nombre);
    $correo = filter_var($correo, FILTER_SANITIZE_EMAIL);
    $asunto = htmlspecialchars($asunto);
    $comentario = htmlspecialchars($comentario);

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo "Correo no válido.";
        exit;
    }

    $query = "INSERT INTO contacto (correo, nombre, asunto, comentario) VALUES (:correo, :nombre, :asunto, :comentario)";
    $stmt = $pdo->prepare($query);

s    $stmt->bindParam(':correo', $correo);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':asunto', $asunto);
    $stmt->bindParam(':comentario', $comentario);

    if ($stmt->execute()) {
        echo "Mensaje enviado con éxito.";
    } else {
        echo "Hubo un error al enviar el mensaje. Inténtalo nuevamente.";
    }
}
?>
