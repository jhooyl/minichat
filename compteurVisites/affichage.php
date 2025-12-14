<?php 
include('connectes.php'); 

// Calcul des 
$total_toutes_vues = 0;
if(isset($tous_les_visiteurs)) {
    foreach ($tous_les_visiteurs as $visiteur) {
        $total_toutes_vues += $visiteur['vues'];
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Visites</title>
    <meta http-equiv="refresh" content="120">
</head>
<body>

    <a href="../minichat/minichat.php">Retour au Minichat</a

    <p>
        Visiteurs uniques : <?php echo isset($tous_les_visiteurs) ? count($tous_les_visiteurs) : 0; ?><br>
        Total pages vues : <?php echo $total_toutes_vues; ?>
    </p>

    <table border="1">
        <thead>
            <tr>
                <th>IP</th>
                <th>Vues</th>
                <th>Date</th>
                <th>Heure</th>
            </tr>
        </thead>
        <tbody>
            <?php if(isset($tous_les_visiteurs)) {
                foreach ($tous_les_visiteurs as $visiteur) { ?>
                <tr>
                    <td><?php echo $visiteur['ip']; ?></td>
                    <td><?php echo $visiteur['vues']; ?></td>
                    <td><?php echo date('d/m/Y', $visiteur['timestampp']); ?></td>
                    <td><?php echo date('H:i:s', $visiteur['timestampp']); ?></td>
                </tr>
            <?php } 
            } ?>
        </tbody>
    </table>

</body>
</html>