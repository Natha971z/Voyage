<?php session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Description de votre page web">
    <meta name="author" content="Votre Nom">
    <title>Contact</title>
    <link rel="stylesheet" href="contact.css"> 
    <link rel="icon" type="image/png" href="favicon.png"> 
</head>
<body>
     <?php require_once(__DIR__.'/header.php'); ?>
     <main>
        <h1>Page de contact</h1>
        <section>
            <div class="gauche">
                <h2>Localisez nous</h2>
                <p><i class="fa-solid fa-location-dot color"></i></p>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d102115.24372327422!2d2.073678719293121!3d48.88882946764363!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd54a02933785731%3A0x6bfd3f96c747d9f7!2sFrance!5e0!3m2!1sfr!2sfr!4v1746779158383!5m2!1sfr!2sfr" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                <h2>Nos coordonnées</h2>
                <div>
                    <a href="telto:+590690283836">
                       <p class="color"><i class="fa-solid fa-phone color"></i> 0690 77 77 77</p> 
                    </a>
                        <a class="color" href="mailto:exploratrip@gmail.com">
                        <p><i class="fa-solid fa-envelope color"></i> exploratrip@gmail.com</p> 
                    </a>
                    
                </div>
            </div>
            <div class="droite">
                <h2 class="centre">Nous envoyer un message</h2>
                <form action="contact_ex.php" method="post">
                    <h2>ECRIVEZ NOUS</h2>
                    <input type="text" name="nom" id="nom" placeholder="Entrez votre nom">
                    <input type="text" name="prénom" id="prénom" placeholder="Entrez votre prénom">
                    <input type="email" name="mail" id="mail" placeholder="Votre mail">
                    <textarea name="message" id="message" placeholder="Ecrivez votre message..."></textarea>
                    <input class="button" type="submit" name="envoyer" value="Envoyer">
                </form>
            </div>
     </section>
     </main>
     
     
    
    <?php require_once(__DIR__.'/footer.php'); ?>
</body>
</html>