<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage des données
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $numero_telephone = trim($_POST['numero_telephone']);
    $niveau = trim($_POST['niveau']);
    $age = intval($_POST['age']);
    $password = $_POST['password'];
    $methode_paiement = trim($_POST['methode_paiement']);

    $id_formation = 1;
    $frais = 2500;

    // Validation basique serveur
    if (
        empty($nom) || empty($prenom) || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/^[234]\d{7}$/', $numero_telephone) || empty($niveau) || $age < 15 ||
        empty($password) || empty($methode_paiement)
    ) {
        http_response_code(400);
        echo "Champs invalides.";
        exit;
    }

    // Vérifier si l'email existe déjà
    $check = $conn->prepare("SELECT id_utilisateur FROM utilisateur WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        http_response_code(409);
        echo "Cet email existe déjà.";
        exit;
    }

    // Vérification de la preuve de paiement
    if (!isset($_FILES['preuve_paiement']) || $_FILES['preuve_paiement']['error'] !== 0) {
        http_response_code(400);
        echo "Preuve de paiement manquante ou invalide.";
        exit;
    }

    // Enregistrement du fichier
    $target_dir = "uploads/";
    $file_name = basename($_FILES["preuve_paiement"]["name"]);
    $unique_name = uniqid() . "_" . $file_name;
    $target_file = $target_dir . $unique_name;

    if (!move_uploaded_file($_FILES["preuve_paiement"]["tmp_name"], $target_file)) {
        http_response_code(500);
        echo "Erreur lors du téléchargement du fichier.";
        exit;
    }

    $preuve_paiement = $target_file;

    // Hachage du mot de passe
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insertion de l'utilisateur
    $stmt_user = $conn->prepare("INSERT INTO utilisateur (id_formation, nom, prenom, email, numero_telephone, password, niveau, age) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt_user->bind_param('issssssi', $id_formation, $nom, $prenom, $email, $numero_telephone, $password_hash, $niveau, $age);
    
    if (!$stmt_user->execute()) {
        http_response_code(500);
        echo "Erreur d'inscription utilisateur.";
        exit;
    }

    $id_utilisateur = $conn->insert_id;

    // Insertion du paiement
    $stmt_paiement = $conn->prepare("INSERT INTO paiement (id_utilisateur, id_formation, frais, numero_telephone, methode_paiement, preuve_paiement)
                                     VALUES (?, ?, ?, ?, ?, ?)");
    $stmt_paiement->bind_param('iisdss', $id_utilisateur, $id_formation, $frais, $numero_telephone, $methode_paiement, $preuve_paiement);
    
    if (!$stmt_paiement->execute()) {
        http_response_code(500);
        echo "Erreur lors de l'enregistrement du paiement.";
        exit;
    }

    $id_paiement = $conn->insert_id;

    // Insertion de la demande de formation
    $stmt_demande = $conn->prepare("INSERT INTO demandes_formations (id_utilisateur, id_formation, id_paiement)
                                    VALUES (?, ?, ?)");
    $stmt_demande->bind_param('iii', $id_utilisateur, $id_formation, $id_paiement);

    if (!$stmt_demande->execute()) {
        http_response_code(500);
        echo "Erreur lors de la demande de formation.";
        exit;
    }

    // Succès
    http_response_code(200);
    echo json_encode([
        'status' => 'success',
        'message' => 'Inscription reussie. Votre demande de formaton est en attente.',
        'redirect' => '../projet_stage_test/formations.html'
    ]);
    exit;
} else {
    http_response_code(405);
    echo "Méthode non autorisée.";
    exit;
}
?>