<?php
$password = 'admin123';

// Génère le hash
$hash = password_hash($password, PASSWORD_BCRYPT);

// Affiche le hash
echo "Hash généré pour 'admin123' :<br>";
echo "<code>$hash</code>";
?>