<?php
include('bdd.php');
$ip = $_SERVER['REMOTE_ADDR'];
$tempActuel = time();


$query = $bdd->prepare("SELECT * FROM connectes WHERE ip = '$ip'");  //did he come before
$query->execute();
$donnees = $query->fetch(); 


if($donnees){ //yes then we update
    $update = $bdd->prepare("UPDATE connectes SET timestampp = '$tempActuel', vues = vues + 1 WHERE ip = '$ip'");
    $update->execute();
} else {
    //no : add 
    $insert = "INSERT INTO connectes(ip, timestampp, vues) VALUES('$ip', $tempActuel, 1)";
    $bdd->exec($insert);
}
$query->closeCursor();


$recup_all = $bdd->query('SELECT * FROM connectes ORDER BY timestampp DESC');
$tous_les_visiteurs = $recup_all->fetchAll(); 
$recup_all->closeCursor();
?>