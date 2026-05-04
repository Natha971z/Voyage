<?php session_start();
        unset($_SESSION["choix_acti"], $_SESSION["choix_pays"], $_SESSION["nbBillet"], $_SESSION["desti"],$_SESSION["prix_desti"]);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Description de votre page web">
    <meta name="author" content="Votre Nom">
    <title>Réserver</title>
    <link rel="stylesheet" href="reservation.css"> <!-- Lien vers une feuille de style -->
    <link rel="icon" type="image/png" href="favicon.png"> <!-- Favicon -->
</head>
<body>
    <?php require_once(__DIR__.'/header.php'); ?>
    <div class="entete-reserv">
        <h1 class="titre_reserv">Vous êtes intérressez par nos offres de voyages ?</h1>
        <p class="text_reserv">Ajouter une de nos destinations dans vos réservations</p> 
    </div>
    
    <?php if(isset($_SESSION["User"])) : ?>
        <div class="partie_selec">
            <div class="box_btn_reserv">
                <p class="text_btn">Commencer une nouvelle réservation TEMPS ESTIMÉ : 1min</p>
                <a href="reserver_pays.php">
                    <button class="btn_reserv">Réserver un voyage </button>
                </a> 
            </div>
        </div>
        
        
    <?php else : ?>
        <div class="partie_selec">
            <p class="text_btn">Pour réserver un voyage vous devez être connecter</p>
            <div class="box_btn_reserv">
                <a href="login.php">
                    <button class="btn_reserv">Se connecter</button>
                </a> 
            </div>
        </div>
        
    <?php endif ?>

    <?php require_once(__DIR__.'/footer.php'); ?>
</body>
</html>