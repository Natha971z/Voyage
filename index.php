<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Description de votre page web">
    <meta name="author" content="Votre Nom">
    <title>Acceuil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="index1.css"> <!-- Lien vers une feuille de style -->
    <link rel="icon" type="image/png" href="favicon.png"> <!-- Favicon -->
</head>
<body>
    <?php require_once(__DIR__.'/header.php'); ?>
    <section class="entete_page">
        <h1>Bienvenue sur ExploraTrip !</h1>
        <div class="box_log">
            <img class="log"src="img\logo_expora_sans_nom.png" alt="">
        </div>
        <p> Vous rêvez de nouveaux horizons, d’aventures inoubliables, de paysages à couper le souffle ? </br> Notre site vous propose les meilleures destinations de voyages.</br> 
        </br>
        </br>
        <section class="carrou">
                <div class="carrousel">  
                <div class="carrousel-images">
                <div class="destination">
                </div>
                    <img src="img\WhatsApp Image 2025-05-09 à 08.15.08_4ed1dfeb.jpg" alt="carrousel 1" class="img-carrousel">
                    <img src="img\WhatsApp Image 2025-05-09 à 08.15.08_45aa8043.jpg" alt="carrousel 2" class="img-carrousel">
                    <img src="img\WhatsApp Image 2025-05-09 à 08.15.09_39e0f7c4.jpg" alt="carrousel 3" class="img-carrousel">
                    <img src="img\WhatsApp Image 2025-05-09 à 08.15.09_068283df.jpg" alt="carrousel 4" class="img-carrousel">
                    <img src="img\WhatsApp Image 2025-05-09 à 08.15.09_628193ed.jpg" alt="carrousel 5" class="img-carrousel">
                    <img src="img\WhatsApp Image 2025-05-09 à 08.15.09_f09417d9.jpg" alt="carrousel 6" class="img-carrousel">
                </div>
            </div> 
        </section>
    </section>
    
    <?php
    $server = "localhost";
    $username = "root";
    $password = "";
    $db_name = "projet_voyage";

    $conn = mysqli_connect($server, $username, $password, $db_name);

    if (!$conn) {
        die("La connexion à la base de données a échoué : " . mysqli_connect_error());
    }

    $sql = "SELECT commentaire, note, utilisateur.nom AS utilisateur_nom, destination.nom 
            FROM avis
            JOIN utilisateur ON avis.id_utilisateur = utilisateur.id_utilisateur
            JOIN destination ON avis.id_destination = destination.id_destination
            LIMIT 3 ";
            
    $result = mysqli_query($conn, $sql); 
?>
    <section class="temoignage">
        <h2>Les témoignages de nos utilisateurs</h2>
        <div class="box_avis">
            <?php if (mysqli_num_rows($result) > 0 ) {  
                while($row = mysqli_fetch_assoc($result)){
                        echo '<div class="avis">';
                        echo '<p class="nom"><strong>' . $row['utilisateur_nom'] . '</strong></p>';
                        echo '<div class="star">';
                    for($note = 0; $note < $row['note']; $note++){
                        echo '<i class="fa-solid fa-star"></i>';   
                    }
                    echo '</div>';
                    echo '<p class="commentaire">' . $row['commentaire'] . '</p>'; 
                    echo '</div>';
                }
            }?>
        </div>
    </section>
    <?php require_once(__DIR__.'/footer.php'); ?>
</body>
</html>