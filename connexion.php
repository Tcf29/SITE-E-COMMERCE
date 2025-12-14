<?php
session_start();
$actif="d-none";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONNEXION1</title>
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous" defer></script>
    <link rel="stylesheet" href="assets/CSS/style.css">  
</head>
<body class="forme">
    <button class="btn btn-sm btn-dark btn-outline-primary text-white"><a href="pagePrincipaleFronted.php" class="text-white"><i class="fas fa-angle-left"> Retour</i></a></button>
   <div class="alert alert-danger bg-danger m-0 alert-dismissible <?php if(isset($_GET["active"])){
                 if ($_GET["active"]=="alert_danger"){ $actif="";}else{ $actif="d-none";} } echo $actif; ?>">
      <p class="text-white fw-5 h5 text-center">
         <?php
       if(!isset($_SESSION["message"])){
          echo " ";
        }else{
          echo $_SESSION["message"];
       }
       ?>
      </p>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
    </div>
  
    <div class="container">
            <div class="text-primary inscription">
                BIENVENUE SUR L'INTERFACE DE CONNEXION DE <span class="text-warning">KJLS_FAST</span>
            </div>
        <form action="ADMIN/CONTROLLER/userController.php?action=connexion" method="POST" class="w-75 formes p-2 position-relative">
            <div class="position-relative row">
            <div class="py-2">
                <label for="EMAIL" class="form-label text-info">EMAIL</label>
                <input type="email" name="email" id="EMAIL" placeholder="EMAIL" required class="form-control w-100">
            </div>
            <div class="py-2">
                <label for="password" class="form-label text-info">MOT DE PASSE</label>
                <input type="password" name="password" id="password" placeholder="MOT DE PASSE" required class="form-control w-100">
            </div>
            <div class="text-center py-3"> 
                <button class="btn btn-lg btn-outline-success text-info w-50 forme">Se Connecter</button>
            </div>
            <div class="text-info text-center">
                <p class="compte">vous n'êtes pas encore inscrit? <a href="inscription.php" class="text-success">S'inscrire</a></p>
                <p class="compte">Retrouver nous sur <br />
                <a href="https://www.google.com"><i class="fa-brands fa- fa-google"></i></a>   
                <a href="https://www.facebook.com"><i class="fa-brands fa- fa-facebook"></i></a>      
                <a href="https://www.instagram.com"><i class="fa-brands fa- fa-instagram"></i></a>
                </p>
            </div>
            </div>
        </form>
    </div>
    <script>
    const nav=document.querySelector(".alert");
document.addEventListener("DOMContentLoaded",()=>{
    const url= new URL(window.location);
setTimeout(() => {
   nav.classList.add("d-none");
    url.searchParams.delete("active");
   window.history.replaceState({},"",url);
   },3000);
});
    </script>
</body>
</html>
    <!-- <i class="fa-classic fa-solid fa-user position-absolute top-50"></i> -->
     <!--  <i class="fa-classic fa-solid fa-lock"></i> -->