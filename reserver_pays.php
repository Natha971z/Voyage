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
    $sql_pays = "SELECT DISTINCT pays FROM destination";
    $pays_taitement = $login_db->prepare($sql_pays);
    $pays_taitement -> execute();
    $pays = $pays_taitement -> fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Description de votre page web">
    <meta name="author" content="Votre Nom">
    <title>Reserver-Pays</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond&family=Nunito&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="reservation.css"> <!-- Lien vers une feuille de style -->
    <link rel="icon" type="image/png" href="favicon.png"> <!-- Favicon -->
</head>
<body>
    <?php require_once(__DIR__.'/header.php'); ?>
    <div  class="partie_selec">
        <h1 class="titre_reserv">RESERVATION : Etape 1</h1>
        <h2 class="titre_second">Choisissez le pays dans lequel vous souhaitez voyager</h2>
        <form id="form_choix_pays" action="reserver_destination.php " method="POST">
            <?php foreach($pays as $p) : ?>
                <div class="choix-dispo">
                    <div class="pays_flag">
                        <p class="pays"><?php echo $p["pays"]; ?></p>
                        <img class="flag" src="https://flagcdn.com/<?php echo $code_iso[strtolower($p['pays'])]?>.svg" alt="drapeau <?php echo $p['pays'];?>">
                    </div>
                    <input type="radio" name="choix_pays" value="<?php echo $p['pays']; ?>" id="choix_pays" required>  
                </div>
            <?php endforeach ?>
        </form>
        <div class="box-button">
            <a href="Reserver.php">
                <button class="btn_retour">Retour</button>
            </a>
            <button class="btn_suivant"type="submit" form="form_choix_pays">Suivant</button>
        </div>
    </div>
    <?php require_once(__DIR__.'/footer.php'); ?>
</body>
</html>