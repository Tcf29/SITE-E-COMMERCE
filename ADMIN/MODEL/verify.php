<?php
$dsn="sql105.infinityfree.com";
$user_name="if0_40641257";
$password="titian2000";
$dbname="if0_40641257_E_COMMERCE";
$pdo=new PDO("mysql:host=$dsn;dbname=$dbname;charset=utf8",$user_name,$password);
if(!$pdo){
    $message="Erreur de connexion a la base de donnee";
    header("Location:../../connexion.php?active=alert_danger&message=$message");
}else{
    $message="Connexion reussie";
    header("Location:../../connexion.php?active=alert_success&message=$message");
}

?>