<?php session_start();
    try{
        $login_db = new PDO('mysql:host=localhost;dbname=projet_voyage;charset=utf8','root','',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],);
        }
        catch(Exception $e){
            die("Erreur :" . $e -> getMessage());
        }
       // if(!isset($_SESSION["choix_pays"])){
             $_SESSION["choix_pays"]=$_POST["choix_pays"];
        //}
    $sql_destination = "SELECT nom, climat, date_depart, date_retour, prix FROM destination 
    JOIN voyage ON voyage.id_destination = destination.id_destination WHERE pays = ?";
    $desti_traitement = $login_db ->prepare($sql_destination);
    $desti_traitement -> execute([$_SESSION["choix_pays"]]);
    $destination = $desti_traitement -> fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Description de votre page web">
    <meta name="author" content="Votre Nom">
    <title>Reserver-Destination</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond&family=Nunito&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="voyage.css"> <!-- le css est liée a la page voyage.php  -->
    <link rel="stylesheet" href="reservation">
    <link rel="icon" type="image/png" href="favicon.png"> <!-- Favicon -->
</head>
<body>
    <?php require_once(__DIR__.'/header.php'); ?>
    <div class="partie_selec">
        <h1 class="titre_reserv">Reservation : Etape 2 </h1>
        <h2 class="titre_second">Choisissez la destination que vous voulez</h2>
        <div class="selection_voy">
            <?php foreach($destination as $desti) : ?>
                    <div class="box">
                        <p class="box-ville"><?php echo $desti["nom"];?></p>
                        <p class="climat"> Climat : <?php echo $desti["climat"]; ?> </p>
                        <div class="date">
                            <p><i class="fas fa-plane-departure"></i> : <?php echo date('d/m/Y',strtotime($desti['date_depart']));?></p>
                            <p><i class="fa-solid fa-arrow-right"></i></p>
                            <p><i class="fas fa-plane-arrival"></i> : <?php echo date('d/m/Y',strtotime($desti["date_retour"])); ?></p>
                        </div>
                        <p class="prix"><?php echo $desti["prix"];?> €</p>
                
                        <form action="reserver_billet.php" method="post">
                            <input type="hidden" name="destination" value="<?php echo $desti["nom"]?>">
                            <input type="hidden" name="prix_desti" value="<?php echo $desti["prix"]?>">
                            <div class = "box-bouton">
                                <button class="bouton-voyage" type="submit">Choisir</button>
                            </div>
                        </form>
                    </div>  
            <?php endforeach ?>
        </div>
        <div class="box-button">
            <a href="reserver_pays.php">
                <button class="btn_retour">Retour</button>
            </a>
        </div>
    </div>
    
    <?php require_once(__DIR__.'/footer.php'); ?>
</body>
</html>