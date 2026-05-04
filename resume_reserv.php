<?php session_start();
    try{
        $login_db = new PDO('mysql:host=localhost;dbname=projet_voyage;charset=utf8','root','',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],);
        }
        catch(Exception $e){
            die("Erreur :" . $e -> getMessage());
        }
    $sqlIdVoy = "SELECT id_voyage FROM voyage 
    JOIN destination ON destination.id_destination = voyage.id_destination 
    WHERE nom = ?";
    $ID_Traitement = $login_db -> prepare($sqlIdVoy);
    $ID_Traitement -> execute([$_SESSION["desti"]]);
    $id_voy = $ID_Traitement -> fetch();

    //verifie si une activité a été choisi
    if(isset($_POST['choix_acti'])){
        $_SESSION["choix_acti"] = $_POST["choix_acti"];//tablo
    }
    $compt = 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Description de votre page web">
    <meta name="author" content="Votre Nom">
    <title>Validation réservation</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond&family=Nunito&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="reservation.css"> <!-- -->
    <link rel="icon" type="image/png" href="favicon.png"> <!-- Favicon -->
</head>
<body>
    <?php require_once(__DIR__.'/header.php'); ?>
    <section>
        <?php if(isset($_POST["validation"]) && $_POST["validation"] === "true") : ?>
            <?php
                $sqlReservation = "INSERT INTO reservation (id_utilisateur,id_voyage,nb_billet,date_reservation,statut) VALUES (:id_utilisateur, :id_voyage, :nb_billet, :date_reservation, :statut)";
                $reservationTrai = $login_db -> prepare($sqlReservation);
                $reservationTrai -> execute([
                    "id_utilisateur" => $_SESSION["User"]["id"],
                    "id_voyage" => $id_voy["id_voyage"],
                    "nb_billet" => $_SESSION["nbBillet"],
                    "date_reservation" => date('Y-m-d'),
                    "statut" => 'en attente'
                ]);
                if(!empty($_SESSION["choix_acti"])){
                        // recup de l'ID de la reservation 
                        $sqlIDReserv = "SELECT id_reservation FROM reservation WHERE id_utilisateur = :id_utili AND id_voyage = :id_voy";
                        $IDReserTraitement= $login_db -> prepare($sqlIDReserv);
                        $IDReserTraitement -> execute([
                            "id_utili" => $_SESSION["User"]["id"],
                            "id_voy" => $id_voy["id_voyage"]
                        ]);
                        $ID_reserv = $IDReserTraitement -> fetch();
                     foreach($_SESSION["choix_acti"] as $acti){
                        // recup l'ID de l'activité en cours 
                        $sqlIDActi = "SELECT id_activite FROM activité WHERE nom = ?";
                        $IDActiTraitement= $login_db -> prepare($sqlIDActi);
                        $IDActiTraitement -> execute([$acti]);
                        $ID_acti = $IDActiTraitement -> fetch();

                        //insertion dans la base des activités à reserver
                        $sqlReserActi ="INSERT INTO reservation_activité (id_reservation, id_activite) VALUES (:reser, :id_acti)";
                        $reserActiTrai = $login_db -> prepare($sqlReserActi);
                        $reserActiTrai -> execute([
                            "reser" => $ID_reserv["id_reservation"],
                            "id_acti" => $ID_acti["id_activite"]
                        ]);

                        //suupression des données de reservation en session
                        unset($_SESSION["choix_acti"], $_SESSION["choix_pays"], $_SESSION["nbBillet"], $_SESSION["desti"],$_SESSION["prix_desti"]);
                     }
                }
            ?>
            <div class="partie_selec">
                <h1 class="titre_reserv">Merci pour votre réservation <?php echo $_SESSION["User"]["nom"]; ?> !</h1>
                <p class="titre_second">Vous pouvez retrouver votre réservation sur<a class="titre_second under" href="login.php">votre compte</a></p>
            </div>
            
        <?php else : ?>
            <div class="partie_selec">
               <h1 class="titre_reserv">Le resumé de votre réservation</h1>
               <div class="fiche">
                    <p class="elem"><span class="attri">Nom : </span><?php echo $_SESSION["User"]["nom"];?></p>
                    <p class="elem"><span class="attri">Pays : </span><?php echo $_SESSION["choix_pays"];?></p>
                    <p class="elem"><span class="attri">Destination : </span><?php echo $_SESSION["desti"]; ?> <span class="detail">(<?php echo $_SESSION["prix_desti"]; ?> €)</span></p>
                    <p class="elem"><span class="attri">Nombre de billet : </span><?php echo $_SESSION["nbBillet"]; ?></p>
                    <?php if(!empty($_SESSION["choix_acti"])) : ?>
                        <?php foreach($_SESSION["choix_acti"] as $acti): ?>
                            <?php // recup le prix de l'activité en cours 
                                $sqlPrix = "SELECT prix FROM activité WHERE nom = ?";
                                $prixTraitement= $login_db -> prepare($sqlPrix);
                                $prixTraitement -> execute([$acti]);
                                $prix = $prixTraitement -> fetch();
                            ?>
                            <p class="elem"><span class="attri">Activité <?php echo $compt ?> : </span><?php echo $acti; ?> <span class="detail">(<?php echo $prix["prix"];?> €)</span></p>
                            <?php $compt+=1 ; ?>
                        <?php endforeach ?>
                    <?php endif ?>
                    <div class="box-button">
                        <a href="Reserver.php">
                            <button class="btn_retour red">Annuler</button>
                        </a>
                        <form action="" method="POST">
                            <button class="btn_suivant" type="submit" name="validation" value="true">Valider</button> 
                        </form>
                    </div>
               </div>
                
             </div>
        <?php endif ?> 
           
    </section>
    
    <?php require_once(__DIR__.'/footer.php'); ?>
</body>
</html>