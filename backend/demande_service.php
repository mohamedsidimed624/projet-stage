<?php
header('Content-Type: application/json'); // Important pour la réponse AJAX

require_once('config/database.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage des données
    $nom = trim($_POST['nom_client']);
    $email = trim($_POST['email_client']);
    $telephone = trim($_POST['numTele_client']);
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $type_id = (int)$_POST['type_id'];

    // Validation des données
    $errors = [];
    
    if (empty($nom)) {
        $errors[] = 'Le nom est obligatoire';
    }
    
    if (empty($email)) {
        $errors[] = 'L\'email est obligatoire';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format d\'email invalide';
    }
    
    if (empty($telephone)) {
        $errors[] = 'Le numéro de téléphone est obligatoire';
    } elseif (!preg_match('/^[234]\d{7}$/', $telephone)) {
        $errors[] = 'Format de téléphone invalide (doit commencer par 2,3 ou 4 et avoir 8 chiffres)';
    }
    
    if (empty($titre)) {
        $errors[] = 'Le titre est obligatoire';
    }
    
    if (empty($description)) {
        $errors[] = 'La description est obligatoire';
    }
    
    if (!in_array($type_id, [1, 2, 3, 4, 5])) { // Adaptez selon vos types de services
        $errors[] = 'Type de service invalide';
    }
    
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'errors' => $errors]);
        exit;
    }
    
    // Insertion en base de données
    $sql = "INSERT INTO services (nom_client, email_client, numTele_client, titre, description, type_id, date_creation)
            VALUES (?, ?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $nom, $email, $telephone, $titre, $description, $type_id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Demande enregistrée avec succès'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Erreur lors de l\'enregistrement: ' . $stmt->error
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