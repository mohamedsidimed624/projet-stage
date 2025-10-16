<?php
// connexion à la base
require_once 'config/database.php'; // Utilisez le même fichier de configuration

if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'Database connection error']));
}

if (isset($_POST['email'])) {
    $email = trim($_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'format_invalide']);
        exit;
    }

    $stmt = $conn->prepare("SELECT id_utilisateur FROM utilisateur WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'existe']);
    } else {
        echo json_encode(['status' => 'success', 'message' => 'ok']);
    }

    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Email non fourni']);
}
$conn->close();
?>