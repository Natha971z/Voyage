<?php session_start();
    try{
        $login_db = new PDO('mysql:host=localhost;dbname=projet_voyage;charset=utf8','root','',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],);
        }
        catch(Exception $e){
            die("Erreur :" . $e -> getMessage());
        }
        $_SESSION["desti"] = $_POST["destination"];
        $_SESSION["prix_desti"] = $_POST["prix_desti"];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Description de votre page web">
    <meta name="author" content="Votre Nom">
    <title>Reserver-billet</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond&family=Nunito&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="reservation.css"> <!-- -->
    <link rel="icon" type="image/png" href="favicon.png"> <!-- Favicon -->
</head>
<body>
    <?php require_once(__DIR__.'/header.php'); ?>
    <div class="partie_selec">
       <h1 class="titre_reserv">Reservation : Etape 3</h1>
       <h2 class="titre_second">Choisissez une quantité de billet pour votre voyage</h2>
        <form action="reservation_activite.php" id="form_nb_billet" method="post">
            <input class="billet" type="number" name="nb_billet" value="1" min="1" max="10" required>
        </form>
        <div class="box-button">
            <a href="reserver_destination.php">
                <button class="btn_retour">Retour</button>
            </a>
            <button class="btn_suivant" type="submit" form="form_nb_billet">Suivant</button>
        </div>
    </div>
    <?php require_once(__DIR__.'/footer.php'); ?>
</body>
</html>