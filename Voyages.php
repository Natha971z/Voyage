<?php session_start();
    $serveur="localhost";
    $username="root";
    $mdp="";
    $name_db="projet_voyage";

    $connex = mysqli_connect($serveur,$username,$mdp,$name_db);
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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Description de votre page web">
    <meta name="author" content="Votre Nom">
    <title>Voyages</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond&family=Nunito&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="voyage.css"> <!-- Lien vers une feuille de style -->
    <link rel="icon" type="image/png" href="img\logo_exp(ora_sans_nom.png"> <!-- Favicon -->
</head>
<body>
    <?php require_once(__DIR__.'/header.php'); ?>
    <section class="entete-voyage">
    <h1 class="titre-voyage">Bienvenue sur notre sélection de voyage</h1>
            <p class="presentation"><span class="nom-site">EXPLORATRIP</span> vous propose une liste de voyage diversifiée au 4 coins du monde 
            dans les destinations les plus renommées du globe</p>
    </section>
    <section class="main-voyage">
        <h1 class="titre-main-voy">Découvrez nos offres de voyages</h1>
    <form method="Post" class="ligne-search">
        <select name="Tri" id="tri">
            <option value="" disabled selected>Trier par</option>
            <option value="Destination">Destination</option>
            <option value="Dates">Date</option>
            <option value="Prix">Prix</option>
            <option value="Note">Note</option>
        </select>
            <input class="search" type="search" name="search" placeholder="Rechercher">
            <button class="bouton-recherche" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
        <?php
        //SQL POUR le tri
        $mess_search="";
            if(isset($_POST['search'])){
                $search = $_POST['search'];
            }
            if(isset($_POST['Tri'])){
                $mess_search = "Tri par : " .$_POST['Tri'];
                if(isset($_POST['Tri']) && !empty($search)){
                    $mess_search = "Trier par : '" .$_POST['Tri']."'"."<br> pour : '" .$search."'";
                }
                switch($_POST['Tri']){
                    case "Destination":
                        if(isset($search) && !empty($search)){
                            $sql_desti="SELECT nom, pays FROM destination WHERE nom = '$search' OR pays = '$search' ORDER BY nom ASC";
                        }
                        else
                            $sql_desti="SELECT nom, pays FROM destination ORDER BY nom ASC";
                    break;
                    case "Dates":
                        if(isset($search) && !empty($search)){
                            $sql_desti="SELECT nom, pays, date_depart, date_retour FROM destination
                            JOIN voyage ON voyage.id_destination = destination.id_destination WHERE nom = '$search' OR pays = '$search'
                            ORDER BY date_depart ASC ";
                        }
                        else
                            $sql_desti="SELECT nom, pays, date_depart, date_retour FROM destination
                            JOIN voyage ON voyage.id_destination = destination.id_destination ORDER BY date_depart ASC ";
                    break;
                    case "Prix":
                        if(isset($search) && !empty($search)){
                            $sql_desti="SELECT nom, pays,prix FROM destination
                            JOIN voyage ON voyage.id_destination = destination.id_destination WHERE nom = '$search' OR pays = '$search' 
                            ORDER BY prix ASC";
                        }
                        else
                            $sql_desti="SELECT nom, pays,prix FROM destination
                            JOIN voyage ON voyage.id_destination = destination.id_destination ORDER BY prix ASC";
                    break;
                    case "Note" :
                        if(isset($search) && !empty($search)){
                            $sql_desti="SELECT nom, pays, AVG(note) AS moy FROM destination
                            JOIN avis ON avis.id_destination = destination.id_destination
                            WHERE nom = '$search' OR pays = '$search' GROUP BY destination.nom, destination.pays ORDER BY moy DESC";
                        }
                        else
                            $sql_desti="SELECT nom, pays, AVG(note) AS moy FROM destination
                            JOIN avis ON avis.id_destination = destination.id_destination
                            GROUP BY destination.nom, destination.pays ORDER BY moy DESC";
                    break;
                    default:
                        $sql_desti="SELECT nom, pays FROM destination";
                    
                }
            }
            elseif(isset($search) && !empty($search)){
                $sql_desti="SELECT nom, pays FROM destination WHERE nom = '$search' OR pays = '$search'";
                $mess_search = "Recherche pour : '" .$search."'";
            }
            else{
                $sql_desti="SELECT nom, pays FROM destination";
            }
            $desti = mysqli_query($connex, $sql_desti); 
        ?>
        <?php if(!empty($mess_search)) :?>
                <p class="message-search"><?php echo $mess_search; ?></p>
            <?php endif ?>
        <div class="container">
            <?php if(mysqli_num_rows($desti) > 0):?>
                <?php while($ligne= mysqli_fetch_assoc($desti)): ?>
                    <div class="box">
                        <p class="box-ville"><?php echo $ligne["nom"];?></p>
                        <div class="pays">
                            <p>Pays : <?php echo $ligne["pays"];?></p>
                            <img class="flag" src="https://flagcdn.com/<?php echo $code_iso[strtolower($ligne['pays'])]?>.svg" width="30" alt="">
                        </div>
                        <?php 
                            $sql_date_prix ="SELECT date_depart, date_retour, prix, climat FROM voyage JOIN destination
                            ON destination.id_destination = voyage.id_destination WHERE destination.nom = '".$ligne['nom']."'";
                            $date_prix = mysqli_query($connex,$sql_date_prix); 
                        ?>
                        <?php if($row_data = mysqli_fetch_assoc($date_prix)) : ?>
                            <p class="climat"> Climat : <?php echo $row_data["climat"]; ?> </p>
                            <div class="date">
                                <p><i class="fas fa-plane-departure"></i> : <?php echo date('d/m/Y',strtotime($row_data['date_depart']));?></p>
                                <p><i class="fa-solid fa-arrow-right"></i></p>
                                <p><i class="fas fa-plane-arrival"></i> : <?php echo date('d/m/Y',strtotime($row_data["date_retour"])); ?></p>
                            </div>
                            <p class="prix"><?php echo $row_data["prix"];?> €</p>
                        <?php endif ?>
                        <form action="detail_voyage.php" method="POST">
                            <input type="hidden" name="destination" value="<?php echo $ligne["nom"]?>">
                            <div class = "box-bouton">
                                <button class="bouton-voyage" type="submit">Accéder</button>
                            </div>
                        </form>
                    </div>
                <?php endwhile?>   
            <?php else :?>
                <p>Aucun voyage disponible</p>           
            <?php endif?>
        </div>
    </section>
    <?php require_once(__DIR__.'/footer.php'); ?>
</body>
</html>