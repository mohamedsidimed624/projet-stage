<?php 
include('../config/database.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM utilisateur WHERE id_utilisateur = $id";
    mysqli_query($conn, $query);
}

header("Location: utilisateurs.php");
exit;
?>