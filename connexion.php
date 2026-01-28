<?php
$servername = "localhost";   // ou 127.0.0.1
$username   = "root";
$password   = "";
$dbname     = "isfamb_db";

// Connexion à MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}
?>
