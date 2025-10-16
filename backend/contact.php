<?php
header('Content-Type: application/json'); // Important pour la réponse AJAX

session_start();
require_once 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);

    // Validation des données
    $errors = [];
    
    if (empty($nom)) {
        $errors[] = "Le nom est obligatoire";
    }
    
    if (empty($email)) {
        $errors[] = "L'email est obligatoire";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Adresse email invalide";
    }
    
    if (empty($message)) {
        $errors[] = "Le message est obligatoire";
    } elseif (strlen($message) < 10) {
        $errors[] = "Le message doit contenir au moins 10 caractères";
    }
    
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => implode("\n", $errors)
        ]);
        exit;
    }

    // Insertion en base de données
    $stmt = $conn->prepare("INSERT INTO messages_contact (nom, email, message, date_envoi) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $nom, $email, $message);

    if ($stmt->execute()) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Message envoyé avec succès!'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Erreur lors de l\'envoi du message: ' . $conn->error
        ]);
    }

    $stmt->close();
    $conn->close();
} else {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'message' => 'Méthode non autorisée'
    ]);
}
?>