<?php
session_start();
require_once '../SERVICES/vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
// ***************debut function*********************//
 function sendEmail($send,$subject,$message,$usersend){
    try {
        $mail = new PHPMailer(true); // Instantiation de PHPMailer avec des exceptions

    // Configuration du serveur SMTP
    // $mail->SMTPDebug =1; // Activer le débogage SMTP (0 = désactivé, 1 = messages client, 2 = messages client et serveur)
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // Définir le serveur SMTP
    $mail->SMTPAuth = true;            // Activer l'authentification SMTP
    $mail->Username = 'titianchouquet@gmail.com '; // Votre adresse e-mail password:oeyt wwxc tizp wieo/shwt myju asfe vtaz
    $mail->Password = 'oeyt wwxc tizp wieo';      // Votre mot de passe
    $mail->SMTPSecure = 'ssl';          // Activer le chiffrement TLS
    $mail->Port = 465;                  // Port TCP à utiliser

    // Destinataires  
    $mail->setFrom("titianchouquet@gmail.com", "LEKEUFACK"); // L'expéditeur
    $mail->addAddress("titianchouquet@gmail.com", "KJLS"); // Ajouter un destinataire
    // Contenu de l'e-mail
    $mail->isHTML(true); // Définir le format de l'e-mail sur HTML
    $mail->Subject = "Nouveau message depuis KJLS FAST";
    $mail->Body="<div style='background-color: #f6f6f7; padding:5px;'>
    <h2 style=' color: gray; padding:3px 0 5px 0; font-size:0.8em;'>SUBJECT:<u style=' color: red; text-align:center;'>$subject</u><h2>
    <h2 style=' color: gray; padding:2px 0 5px 0; font-size:0.8em;'>NAME USER:<u style=' color: red; text-align:center;'>$usersend</u><h2>
    <h2 style=' color: gray; padding:3px 0 5px 0; font-size:0.8em;'>Email Send:<u style=' color: red; text-align:center;'>$send</u><h2>
    <div style=' color:rgba(15, 35, 150, 0.719) ;
        font-size: 1.05em;
        font-weight: bolder;
        font-size:0.6em;
        '>".$message."</div>
    </div>";
    $mail->AltBody = 'Ceci est un message test en texte brut.';
    // Envoyer l'e-mail
    $mail->send();
    $_SESSION["message"]="Votre message à été envoyer avec succés.Merci de nous avoir contacter!";
    header("location:../../pagePrincipaleFronted.php?chf=CONTACT&active=alert_success");
}catch (Exception $e) {
    $_SESSION["message"]="Le message n'a pas pu être envoyé. <br /> Erreur : $mail->ErrorInfo";
    header("location:../../pagePrincipaleFronted.php?chf=CONTACT&active=alert_danger");
}

}
//*****************end function********************//


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $subject = $_POST["subject"]; 
    $email = $_POST['email'];
    $message = $_POST['message'];
    $usersend=$_POST["nom"];
    // Appeler la fonction pour envoyer l'e-mail
    sendEmail($email, $subject, $message,$usersend);   
}