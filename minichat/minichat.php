<?php
    session_start();
    include('bdd.php');

    if(!isset($_SESSION['email'])) {
        header('Location: connexion.php');
        exit();
    }


if(isset($_GET['like'], $_GET['action'])) {

    $messageId = (int) $_GET['like'];
    $email = $_SESSION['email'];

    $req = $bdd->prepare("SELECT 1 FROM likes WHERE message_id = ? AND email = ?");
    $req->execute([$messageId, $email]);
    $dejaLike = $req->fetch();

    if($_GET['action'] === 'plus' && !$dejaLike) {
        $bdd->prepare("INSERT INTO likes VALUES (?, ?)")->execute([$messageId, $email]);
    }

    if($_GET['action'] === 'moins' && $dejaLike) {
        $bdd->prepare("DELETE FROM likes WHERE message_id = ? AND email = ?")
            ->execute([$messageId, $email]);
    }

    header('Location: minichat.php');
    exit();
}   

    if(!empty($_POST['message'])) {
        $msg = $_POST['message'];

        $motVulgaire = ['idiot', 'shit', 'con', 'imbecile', 'merde'];
        
        // remplace ces mots par ****
        $msg = str_ireplace($motVulgaire, '***', $msg);
        // on recupre le dernier message
        $dernier = $bdd->query("SELECT message FROM minichat ORDER BY date_message DESC LIMIT 1")->fetch();


        if(!$dernier || $dernier['message'] != $msg) {
            // on insert le msg
            $bdd->prepare("INSERT INTO minichat(email, pseudo, message, date_message) VALUES(?, ?, ?, NOW())")
                ->execute([$_SESSION['email'], $_SESSION['pseudo'], $msg]);

            //on garde just les derniers 100 msg
            $count = $bdd->query("SELECT COUNT(*) FROM minichat")->fetchColumn();

            if($count > 100) {
                $surplus = $count - 100; 
                $bdd->query("DELETE FROM minichat ORDER BY date_message ASC LIMIT $surplus");
            }
        }
        header('Location: minichat.php');
        exit();
    }

    $msgParPage = 10;
    $totalmsg = $bdd->query("SELECT COUNT(*) FROM minichat")->fetchColumn();
    $nbPages = ceil($totalmsg / $msgParPage);
    $pageActuelle = isset($_GET['page']) ? (int) $_GET['page'] : 1;
    $debut = ($pageActuelle - 1) * $msgParPage;

    $messages = $bdd->query("SELECT * FROM minichat ORDER BY date_message DESC LIMIT $debut, $msgParPage");
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>MiniChat</title>
    </head>
    <body>
        <h2>Bienvenue,  <?php echo htmlentities($_SESSION['pseudo'], ENT_QUOTES); ?></h2>
        <a href="deconnexion.php">Se déconnecter</a>
        <a href="../compteurVisites/affichage.php" target="_blank">les stats des visites</a>

        <form method="POST">
            <textarea name="message" required></textarea><br>
            <input type="submit" value="Envoyer">
        </form>

        <h3>Derniers messages :</h3>
        <?php while($m = $messages->fetch()): ?>
            <p>
                <span style="color: grey; font-size: 0.8em;">
                    [<?php echo date('d/m/Y à H:i', strtotime($m['date_message'])); ?>]
                </span>
                
                <b><?php echo htmlentities($m['pseudo'], ENT_QUOTES); ?> :</b>
                <?php echo htmlentities($m['message'], ENT_QUOTES); ?>

                <!-- bouton Like -->
            <?php
            $reqLikes = $bdd->prepare("SELECT COUNT(*) FROM likes WHERE message_id = ?");
            $reqLikes->execute([$m['num']]);
            $nbLikes = $reqLikes->fetchColumn();
            ?>
            👍 <?php echo $nbLikes; ?>
                <a href="minichat.php?like=<?php echo $m['num']; ?>&action=plus" style="text-decoration:none;">[+]</a>
                <a href="minichat.php?like=<?php echo $m['num']; ?>&action=moins" style="text-decoration:none;">[-]</a>
            </p>

        <?php endwhile; ?>
        <p align="center">
            Pages : 
            <?php
            for($i = 1; $i <= $nbPages; $i++) {
                if($i == $pageActuelle) {
                    echo " $i ";
                }
                else {
                    echo " <a href='minichat.php?page=$i'>$i</a> ";
                }
            }
            ?>
        </p>
    </body>
</html>
