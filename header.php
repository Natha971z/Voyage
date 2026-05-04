<?php
try{
    $login_db = new PDO('mysql:host=localhost;dbname=projet_voyage;charset=utf8','root','',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],);
    }
    catch(Exception $e){
        die("Erreur :" . $e -> getMessage());
    }

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Description de votre page web">
    <meta name="author" content="Votre Nom">
    <link rel="stylesheet" type="text/css" href="header.css"/>
    <link rel="icon" type="image/png" href="favicon.png"><!-- Favicon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <nav>
        <ul>
            <a href="index.php">
                <img class="logo" src="img\logo_exploratrip_transparent.png" alt="Logo Exploratrip">
            </a>
            <div class="menu">
                <li><a href="index.php">Accueil <i class="fa-solid fa-house fa-nav"></i></a></li>
                <li><a href="Voyages.php">Voyages <i class="fa-solid fa-plane fa-nav"></i></a></li>
                <li><a href="Reserver.php">Réserver</a> <i class="fa-solid fa-ticket fa-nav"></i></li>
                <li><a href="Contact.php">Contact <i class="fa-solid fa-envelope fa-nav"></i></a></li>
                <?php if(isset($_SESSION["User"])) : ?>
                    <a class="login" href="login.php"><?php echo $_SESSION["User"]["nom"];?></a>
                <?php else : ?>
                    <a class="login" href="login.php">Connexion</a>
                <?php endif?>
            </div>
            
        </ul>
        
    </nav>
</body>
</html>