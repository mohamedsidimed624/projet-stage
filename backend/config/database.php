<?php 
$host = 'localhost';
$dbname = 'entreprise_db';
$username = 'root';
$password = '';

$conn = mysqli_connect($host, $username, $password, $dbname);
if(!$conn) {
    die("Échec de la connexion à la base de données : " . mysqli_connect_error());
}
?>