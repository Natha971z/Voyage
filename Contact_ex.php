<?php session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "projet_voyage";

$conn = mysqli_connect($servername, $username, $password,$dbname);

if (!$conn) {
    die("La connexion à la base de données a échoué : " . mysqli_connect_error());
}

$nom = $_POST['nom'];
$prenom =  $_POST['prénom']; 
$mail = $_POST['mail'];
$message = $_POST['message'];

$sql = "INSERT INTO contact (nom, prenom, email, message) VALUES ('$nom', '$prenom', '$mail', '$message')";

$result = mysqli_query($conn, $sql);

if ($result) {
    echo "Message envoyé avec succès !";
} else {
    echo "Erreur lors de l'envoi : " . mysqli_error($conn);
}


mysqli_close($conn);
?>