<?php
$username = "root";
$servername = "127.0.0.1";
$password = "";
$dbname = "isfamb_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];
    $mdp1 = $_POST["mdp1"];
    $checkEmail = "SELECT * FROM signup WHERE email='$email'";
$result = $conn->query($checkEmail);

if ($result->num_rows > 0) {
    // Email existe déjà
    echo "<p style='color:red;'>Vous avez déjà un compte avec cet email !</p>";
} else {
    // Email non utilisé → insertion possible
}

    $sql = "INSERT INTO signup (nom, prenom, email, mdp1) 
            VALUES ('$nom', '$prenom', '$email', '$mdp1')";

    if ($conn->query($sql) === TRUE) {
        echo "";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
      <main class="card" role="main">
    <div class="brand" aria-hidden="false">
      <div class="logo">IB</div>
      <div>
        <h1>Isfambeauty — Vos informations</h1>
        <p class="lead">Remplissez le formulaire pour que nous puissions mieux vous connaître.</p>
      </div>
    </div>

    <form id="infoForm" action="" method="post" >
      <div>
        <label for="nom">Nom</label>
        <input id="nom" name="nom" type="text" placeholder="taper votre nom" required/>
      </div>

      <div>
        <label for="prenom">Prénom</label>
        <input id="prenom" name="prenom" type="text" placeholder="taper votre prenomm" required/>
      </div>
      
        <label > adress mail </label>
        <input type="email" name="email" >
        <label > mot de passe </label>
        <input type="password" name="mdp1"  class="mdp1">
        <label > confiramation de mot de passe  </label>
        <input type="password" name="mdp2" class="mdp2" >
        <div class="message_error"></div>

      </div>

      <button type="submit">Envoyer</button>

      <p class="note" id="formNote">Nous respectons votre vie privée — vos données ne seront pas partagées.</p>
    </form>
  </main>
    <script src="script.js"></script>
</body>
</html>