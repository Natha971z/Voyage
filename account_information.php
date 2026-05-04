<?php session_start();
    try{
        $login_db = new PDO('mysql:host=localhost;dbname=projet_voyage;charset=utf8','root','',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],);
        }
        catch(Exception $e){
            die("Erreur :" . $e -> getMessage());
        }
        $code_iso = [
            "france" => "fr",
            "usa" => "us",
            "japon" => "jp",
            "royaume-uni" => "gb",
            "australie" => "au",
            "italie" => "it",
            "espagne" => "es",
            "allemagne" => "de",
            "russie" => "ru",
            "chine" => "cn",
            "brésil" => "br",
            "egypte" => "eg",
            "thaïlande" => "th",
            "turquie" => "tr",
            "canada" => "ca",
        ]; 

        $sql_user = "SELECT * FROM utilisateur WHERE email = ?";
        $user_traitement = $login_db->prepare($sql_user);
        $user_traitement ->execute([$_SESSION['User']["mail"]]);
        $infos_user = $user_traitement -> fetch();
        
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Description de votre page web">
    <meta name="author" content="Votre Nom">
    <title></title>
    <link rel="stylesheet" href="account_info.css"> <!-- Lien vers une feuille de style -->
    <link rel="stylesheet" href="voyage.css">
    <link rel="icon" type="image/png" href="favicon.png"> <!-- Favicon -->
</head>
<body>
<?php require_once(__DIR__.'/header.php'); ?>

<main>
    <h1>Bienvenue <?php echo $_SESSION["User"]["nom"]//$infos_user['nom'];?></h1>
        <section class="main">
            <div class="left">
                <form class="form_left" method="post">
                    <button class="bouton_gauche" type="submit" name="choix" value="infos"><i class="fa-regular fa-circle-user gauche"></i> Vos informations</button>
                    <button class="bouton_gauche" type="submit" name="choix" value="reservation"><i class="fa-regular fa-hourglass-half gauche"></i>Vos réservations</button>
                </form>
                <form class="form_left" action="deconnexion.php">
                    <button class="bouton_gauche" type="submit"> <i class="fa-solid fa-arrow-right-from-bracket gauche"></i> Déconnexion</button>
                </form>
            </div>
            <?php if(isset($_POST["choix"])){
                    $choix = $_POST["choix"];
                }else{
                    $choix = "default";
                }
            ?>
            <div class="right">
                <?php if($choix === "infos" || $choix === "default") : ?> <!-- affiche la partie avec les infos de l'utilisateur dès son arrivée ou si il choisit -->

                    <h2 class="titre-info">VOS INFORMATIONS  <i class="fa-regular fa-address-card"></i></h2>
                    <div class="box-info">
                        <div>
                            <p class="items">ID_Utilisateur : <span class="items-info"><?php echo $infos_user['id_utilisateur']; ?></span> </p>
                            <p class="items">Nom : <span class="items-info"><?php echo $infos_user['nom'];?></span> </p> 
                        </div>
                        <div>
                            <p class="items">E-Mail : <span class="items-info"><?php echo $infos_user['email'];?></span> </p>
                            <p class="items">Date de création : <span class="items-info"><?php echo date('d/m/Y', strtotime($infos_user['date_inscription']));?></span></p>
                        </div>
                        
                    </div>
                <?php else : ?>
                    <?php 
                        // recup de tout les reservations de l'utilisateur
                        $sqlReserv = "SELECT * FROM reservation WHERE id_utilisateur = ?";
                        $reservTrai= $login_db ->prepare($sqlReserv);
                        $reservTrai -> execute([$_SESSION["User"]["id"]]);
                        $reserv = $reservTrai -> fetchAll();
                    ?>
                    <h2 class="titre-info">VOS RESERVATIONS</h2>
                    <div class="box-infoRes">
                        <?php if(empty($reserv)) : ?>
                            <p>Aucune réservation</p>
                        <?php else : ?>
                            <?php foreach($reserv as $r) : ?>
                                <?php
                                    //recup des infos de la destiantion en fonction de la réservation
                                    $sqlInfo="SELECT date_depart, date_retour, prix,nom, pays, climat FROM voyage 
                                    JOIN destination ON destination.id_destination = voyage.id_destination WHERE id_voyage = ?";
                                    $infoTrai= $login_db ->prepare($sqlInfo);
                                    $infoTrai -> execute([$r["id_voyage"]]);
                                    $info_voy = $infoTrai -> fetch();

                                    //recup des activité associé a la reservation
                                    $sqlInfoActi="SELECT nom,type, prix FROM activité 
                                    JOIN reservation_activité ON activité.id_activite = reservation_activité.id_activite 
                                    WHERE id_reservation = ?";
                                    $ActiTrai= $login_db ->prepare($sqlInfoActi);
                                    $ActiTrai -> execute([$r["id_reservation"]]);
                                    $info_acti = $ActiTrai -> fetchAll();

                                ?>
                                <section class="bloc_colum">
                                    <div class="all_reserv">
                                        <section class="voy_acti">
                                            <div class="titre_box_info">
                                                <p class="name_titre">Voyage</p>
                                            </div>
                                            <div class="box">
                                                <p class="box-ville"><?php echo $info_voy["nom"];?></p>
                                                <div class="pays">
                                                    <p>Pays : <?php echo $info_voy["pays"];?></p>
                                                    <img class="flag" src="https://flagcdn.com/<?php echo $code_iso[strtolower($info_voy['pays'])]?>.svg" width="30" alt="">
                                                </div>
                                                <p class="climat">Climat : <?php echo $info_voy["climat"]; ?> </p>
                                                <div class="date">
                                                    <p><i class="fas fa-plane-departure"></i> : <?php echo date('d/m/Y',strtotime($info_voy['date_depart']));?></p>
                                                    <p><i class="fa-solid fa-arrow-right"></i></p>
                                                    <p><i class="fas fa-plane-arrival"></i> : <?php echo date('d/m/Y',strtotime($info_voy["date_retour"])); ?></p>
                                                </div>
                                                <div class="donnee_reserv">
                                                    <p>Nombre de billet : <?php echo $r["nb_billet"] ;?></p>
                                                    <p>Réservé le : <?php echo $r["date_reservation"];?></p>
                                                </div>
                                                <p class="statut">Statut : <?php echo $r["statut"]; ?></p>
                                                <p class="prix"><?php echo $info_voy["prix"] * $r["nb_billet"];?> €</p>
                                                <form action="detail_voyage.php" method="POST">
                                                    <input type="hidden" name="destination" value="<?php echo $info_voy["nom"]?>">
                                                    <div class = "box-bouton">
                                                        <button class="bouton-voyage" type="submit">Accéder</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </section>
                                        <section class="voy_acti">
                                            <div class="titre_box_info">
                                                <p class="name_titre">Activité</p>
                                            </div>
                                            <div class="all_acti">
                                                <?php $prix_total_acti = 0; ?>
                                                <?php if(empty($info_acti)) : ?>
                                                    <p class="not_acti">Aucune activté réservée</p>
                                                <?php else : ?>
                                                    <?php foreach($info_acti as $info_a):?>
                                                        <?php 
                                                            $prix_total_acti += $info_a["prix"];
                                                        ?>
                                                        <div class="box_acti">
                                                            <p class="nom_acti"><?php echo $info_a["nom"]; ?></p>
                                                            <p><span class="type_acti">Type : </span><?php echo $info_a["type"]; ?></p>
                                                            <p class="prix_acti"><?php echo $info_a["prix"]; ?> €</p>
                                                        </div>
                                                    <?php endforeach ?>
                                                <?php endif ?>
                                            </div>
                                        </section>
                                    </div>
                                </section>
                                <div>
                                    <p class="prix_total">Prix Total de la réservation : <?php echo $info_voy["prix"] * $r["nb_billet"] + $prix_total_acti ?>  €</p>
                                </div>
                                <div class="box_supp">
                                    <form action="supp_reserv.php" method="post">
                                        <input type="hidden" name="id_supp" value="<?php echo $r["id_reservation"];?>">
                                        <button class="btn_supp" name="supp" >Supprimer la réservation</button>
                                    </form>
                                </div>
                            <?php endforeach ?>
                        <?php endif ?>
                    </div>
                <?php endif ?>
            </div>
    </section> 
</main>
<?php require_once(__DIR__.'/footer.php'); ?>
</body>
</html>
         
