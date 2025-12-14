<?php
include('bdd.php');

if(isset($_POST['bouton_inscription'])) {
    $pseudo = $_POST['pseudo'];
    $email = $_POST['email'];
    $mdp1 = $_POST['mdp1'];
    $mdp2 = $_POST['mdp2'];
    $ip_visiteur = $_SERVER['REMOTE_ADDR'];


    if(!empty($pseudo) && !empty($email) && !empty($mdp1) && $mdp1 == $mdp2 && filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $verif_mail = $bdd->prepare("SELECT * FROM membres WHERE email = ?");
        $verif_mail->execute([$email]);

        $verif_pseudo = $bdd->prepare("SELECT * FROM membres WHERE pseudo = ?");
        $verif_pseudo->execute([$pseudo]);

        if($verif_mail->rowCount() == 0 && $verif_pseudo->rowCount() == 0) {
            $mdp_crypte = password_hash($mdp1, PASSWORD_DEFAULT);
            $insert = $bdd->prepare("INSERT INTO membres(pseudo, ip, email, motdepasse) VALUES(?, ?, ?, ?)");
            $insert->execute([$pseudo, $ip_visiteur, $email, $mdp_crypte]);

            $message = "inscription reussie";

        } else {
            $message = "email ou pseudo deja utilise";
        }

    } else {
        $message = "formulaire invalide";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Simple</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding: 20px; }
        input { padding: 8px; margin: 5px; width: 250px; }
    </style>
</head>
<body>

<h1>Inscription</h1>

<?php if(isset($message)) echo "<p>$message</p>"; ?>

<form method="POST" action="">
    <input type="text" name="pseudo" required placeholder="Pseudonyme"> <br>
    <input type="email" name="email" placeholder="Votre Email" required value="<?php if(isset($email)) echo $email; ?>"><br>
    <input type="password" name="mdp1" placeholder="Mot de passe" required><br>
    <input type="password" name="mdp2" placeholder="Confirmez le mot de passe" required><br><br>
    <input type="submit" name="bouton_inscription" value="M'inscrire">
</form>

<br>
<a href="index.php">Retour à l'accueil</a>

</body>
</html>
