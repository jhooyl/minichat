<?php
session_start();
include('bdd.php');

if(isset($_POST['bouton_connexion'])) {
    $email = $_POST['email'];
    $mdp = $_POST['mdp'];

    if(!empty($email) && !empty($mdp)) {
        $req = $bdd->prepare("SELECT * FROM membres WHERE email = ?");
        $req->execute([$email]);
        $user = $req->fetch();

        if($user && password_verify($mdp, $user['motdepasse'])) { // alors on se connecte
            
            $_SESSION['id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['pseudo'] = $user['pseudo']; 

            $message = "connexion reussie";
            header('Location: minichat.php');
            exit();

        } else {
            $message = "Email ou mot de passe incorrect";
        }

    } else {
        $message = "Veuillez remplir tous les champs";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Simple</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding: 20px; }
        input { padding: 8px; margin: 5px; width: 250px; }
    </style>
</head>
<body>

<h1>Connexion</h1>

<?php if(isset($message)) echo "<p style='color:red'>$message</p>"; ?>

<form method="POST" action="">
    <input type="email" name="email" placeholder="Votre Email" required value="<?php if(isset($email)) echo $email; ?>"><br>
    <input type="password" name="mdp" placeholder="Mot de passe" required><br><br>
    <input type="submit" name="bouton_connexion" value="Se connecter">
</form>

<br>
<a href="inscription.php">Pas encore inscrit ?</a> | 
<a href="index.php">Retour à l'accueil</a>

</body>
</html>