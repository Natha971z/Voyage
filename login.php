<?php session_start(); 
    try{
        $login_db = new PDO('mysql:host=localhost;dbname=projet_voyage;charset=utf8','root','',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],);
        }
        catch(Exception $e){
            die("Erreur :" . $e -> getMessage());
        }
        if(isset($_SESSION["User"])){
            header("Location: account_information.php");
            exit();
        }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Description de votre page web">
    <meta name="author" content="Votre Nom">
    <title>Connexion</title>
    <link rel="stylesheet" href="login.css"> <!-- Lien vers une feuille de style -->
    <link rel="icon" type="image/png" href="favicon.png"> <!-- Favicon -->
</head>
<body>
    <div class="box">
        <div class="formulaire">
            <h1>Connexion</h1>
            <form method="Post">
                <?php if(!empty($_SESSION["error"])) : ?>
                    <p class="error"><?php echo $_SESSION["error"]; ?></p>
                <?php endif ?>
                <div class="group">
                    <label for="mail">Adresse E-Mail</label><br>
                    <input type="text" name="mail" id="mail" required>
                </div>
                <div class="group">
                    <label for="password">Mot De Passe</label><br>
                    <input type="text" name="password" id="password" required>
                </div>
                
                <div>
                    <button type="submit">Valider</button>
                </div>
                <p>
                    Pas encore de compte ? <a href="">S'inscrire</a>
                </p>
            </form>
        </div>
    </div>
    <?php
        $_SESSION["error"] = "";
        if(isset($_POST['mail']) && isset($_POST['password'])){
            $sqlMDP = "SELECT mot_de_passe,nom FROM utilisateur WHERE email = ?";
            $mdpTraitement = $login_db->prepare($sqlMDP);
            $mdpTraitement-> execute([ $_POST['mail']]);
            $mdp = $mdpTraitement -> fetch();
            if($mdp['mot_de_passe'] === $_POST['password']){
                $sql_user = "SELECT id_utilisateur, nom FROM utilisateur WHERE email = ?";
                $user_traitement = $login_db->prepare($sql_user);
                $user_traitement ->execute([$_POST['mail']]);
                $infos_user = $user_traitement -> fetch();
                $_SESSION["User"] = [
                    "id" => $infos_user["id_utilisateur"],
                    "mail" => $_POST['mail'],
                    "nom" => $infos_user["nom"],
                ];
                header("Location: account_information.php");
                exit();   
            }
            else{
                $_SESSION["error"] = "l'identifiant ou le mot de passe est incorrect";
            }
        }
    ?>
    


</body>
</html>