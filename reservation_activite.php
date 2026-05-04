<?php session_start();
    try{
        $login_db = new PDO('mysql:host=localhost;dbname=projet_voyage;charset=utf8','root','',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],);
        }
        catch(Exception $e){
            die("Erreur :" . $e -> getMessage());
        }
    $_SESSION["nbBillet"] = $_POST["nb_billet"];
    $sqlActivite = "SELECT activité.nom, prix, type FROM activité 
    JOIN destination ON destination.id_destination = activité.id_destination WHERE destination.nom = ? AND prix > 0";
    $activiteTraitement = $login_db -> prepare($sqlActivite);
    $activiteTraitement -> execute([$_SESSION["desti"]]);
    $activite = $activiteTraitement -> fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Description de votre page web">
    <meta name="author" content="Votre Nom">
    <title>Réserver-Activité</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond&family=Nunito&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="reservation.css"> <!-- -->
    <link rel="icon" type="image/png" href="favicon.png"> <!-- Favicon -->
</head>
<body>
    <?php require_once(__DIR__.'/header.php'); ?>
    <div class="partie_selec">
        <h1 class="titre_reserv">Reservation : Etape 4 (optionnel)</h1>
        <form action="resume_reserv.php" method="POST" id="form_activite">
            <?php if(empty($activite)) : ?>
                <p>Aucune activité disponible</p>
            <?php else : ?>
                <?php foreach($activite as $acti): ?>
                    <div class="choix-dispo gap">
                        <div class="box_acti">
                            <p class="nom_acti"><?php echo $acti["nom"]; ?></p>
                            <p><span class="type_acti">Type : </span><?php echo $acti["type"]; ?></p>
                            <p class="prix_acti"><?php echo $acti["prix"]; ?> €</p>
                        </div>
                        <input class="style_check" type="checkbox" name="choix_acti[]" value="<?php echo $acti["nom"]; ?>">
                    </div>
                 <?php endforeach ?>
            <?php endif ?>
        </form>
        <div class="box-button">
            <a href="reserver_billet.php">
                <button class="btn_retour">Retour</button>
            </a>
            <button class="btn_suivant" type="submit" form="form_activite">Suivant</button>
        </div>
    </div>
    <?php require_once(__DIR__.'/footer.php'); ?>
</body>
</html>