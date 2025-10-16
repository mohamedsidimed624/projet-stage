<?php
require_once('../config/database.php');

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action']; // 'valider' ou 'refuser'

    // Protection contre valeurs inattendues
    if (!in_array($action, ['valider', 'refuser'])) {
        die("Action invalide.");
    }

    $stmt = $conn->prepare("UPDATE demandes_formations SET statut = ? WHERE id = ?");
    $stmt->bind_param("si", $action, $id);

    if ($stmt->execute()) {
        header("Location: demandes_formations.php?message=success");
        exit();
    } else {
        echo "Erreur lors de la mise à jour : " . $stmt->error;
    }
} else {
    echo "Paramètres manquants.";
}
?>