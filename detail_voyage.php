<?php session_start();
    // Connexion à la base de données
    $serveur = "localhost";
    $username = "root";
    $mdp = "";
    $name_db = "projet_voyage";

    $connex = mysqli_connect($serveur, $username, $mdp, $name_db);
    if (!$connex) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $destination = $_POST['destination'];
    $sql_desti = "SELECT description FROM destination WHERE nom = '$destination'";
    $desti = mysqli_query($connex, $sql_desti);

    $dos= "img/" . strtolower($destination);
    $images = glob($dos . "/*.jpg");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Détails du voyage">
    <title><?php echo $destination; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond&family=Nunito&display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond&family=Nunito&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="details_voy.css">
</head>
<body>
    <?php require_once(__DIR__.'/header.php'); ?>
    <section class="entree-galerie">
        <?php if(mysqli_num_rows($desti) > 0) :?>
            <?php while($row = mysqli_fetch_assoc($desti)) : ?>
                <div class="ville-description">
                    <h1 class="ville"><?php echo $destination; ?></h1>
                    <h1 class="descrip"><?php echo $row["description"]; ?></h1>
                </div>
            <?php endwhile ?>
        <?php endif ?>
        <h2>Galerie d'image <i class="fa-solid fa-camera"></i></h2>
        <div class="galerie">
            <?php if(empty($images)) : ?>
                <p class="no-image">Aucune image trouvée</p>
            <?php else :?>
                <?php foreach($images as $img) : ?> 
                    <img class="elem-galerie" src=<?php echo $img; ?> alt="">
                <?php endforeach ?>
            <?php endif ?>
        </div>
    </section>
    
    <section class="section-avis">
        <?php
            $sql_avis = "SELECT note, commentaire, date_avis, utilisateur.nom FROM avis JOIN destination ON destination.id_destination = avis.id_destination JOIN utilisateur ON utilisateur.id_utilisateur = avis.id_utilisateur WHERE destination.nom = '$destination'";
            $avis = mysqli_query($connex, $sql_avis);
        ?>
        <h2>Ce que nos voyageurs pensent de cette destination <i class="fas fa-comment-dots"></i></h2>
        <div class="container-avis">
            <?php if(mysqli_num_rows($avis) > 0) : ?>
                <?php while($row = mysqli_fetch_assoc($avis)) : ?>
                    <div class="box-avis">
                        <img class="sans-pp" src="img\sans_pp.png" alt="photo de profil vide">
                        <h3><?php echo $row["nom"]; ?></h3>
                        <div>
                            <?php  for($i=1; $i <= 5; $i++): ?>
                                <?php if($i <= $row["note"]) : ?>
                                    <i class="fas fa-star"></i>
                                <?php else : ?>
                                    <i class="far fa-star"></i>
                                <?php endif ?>
                        <?php endfor ?>
                        </div>
                        <p class="comm"><?php echo $row["commentaire"]; ?></p>
                        <div class="date">
                            <p>Date de publication : <?php echo $row["date_avis"]; ?></p>
                        </div>
                    </div>
                <?php endwhile ?>
            <?php else : ?>
                <p>Aucun avis client disponible pour ce voyage</p>
            <?php endif ?>
        </div>
    </section>
    <?php require_once(__DIR__.'/footer.php'); ?>
</body>
</html>