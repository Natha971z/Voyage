<?php
try{
    $login_db = new PDO('mysql:host=localhost;dbname=projet_voyage;charset=utf8','root','',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],);
    }
    catch(Exception $e){
        die("Erreur :" . $e -> getMessage());
    }
    $sqlSupp = "DELETE FROM reservation WHERE id_reservation = ?";
    $suppTrai = $login_db -> prepare($sqlSupp);
    $suppTrai -> execute([$_POST["id_supp"]]);

    $sqlSuppActi = "DELETE FROM reservation_activité WHERE id_reservation = ?";
    $suppActiTrai = $login_db -> prepare($sqlSuppActi);
    $suppActiTrai -> execute([$_POST["id_supp"]]);

    header("Location: account_information.php");
    exit();

?>