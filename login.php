<?php
session_start();

$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "isfamb_db";

$conn = new mysqli($servername, $username, $password, $dbname);
$error = "";

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données du formulaire
    $email = $_POST['email']; // trim + minuscule
    $mdp = $_POST['mdp1'];

    // Requête pour trouver l'utilisateur
    $sql = "SELECT * FROM signup WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Vérifier mot de passe haché
       if ($mdp === $user['mdp1']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['prenom'] = $user['prenom'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Mot de passe incorrect.";
        }
    } else {
        $error = "Email non trouvé.";
    }
}
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Isfambeauty</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card" role="main">
        <div class="brand">
            <div class="logo">IB</div>
            <div>
                <h1>Connexion</h1>
                <p>Entrez votre email et mot de passe pour vous connecter.</p>
            </div>
        </div>

        <form id="loginForm" action="login.php" method="post">
            <div>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" placeholder="votre email" required>
            </div>

            <div>
                <label for="mdp">Mot de passe</label>
<input type="password" name="mdp1" placeholder="Mot de passe" required>

            </div>

            <button type="submit">Se connecter</button>
            <p class="message_error">
                <?php if(!empty($error)) echo $error; ?>
            </p>
        </form>
    </main>
</body>
</html>
