<?php
session_start();
require_once "SERVICES/routes.php";
$actif="lien";
$active1="d-none";
if(!isset($_SESSION["profil"])){
  $_SESSION["message"]="S'il vous plaît veuiller vous connecter";
  header("location:../connexion.php?active=alert_danger");
}
if(isset($_SESSION["profil"])){
  $role=$_SESSION["profil"]["role"];
  // var_dump($profil);
  // die();
    if($role=="CLIENT"){
       $_SESSION["message"]="Vous n'avez pas les droits requis pour y accéder";
  header("location:../pagePrincipaleFronted.php?active=alert_danger");
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KJLS|ADMIN</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/CSS/styleb.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous" defer></script>
    <script src="assets/JS/javascriptb.js" defer></script>


</head>
<body>

<div class="alert alert-success m-0 alert-dismissible bg-success opacity-75 
    <?php if(isset($_GET["active"])){
                 if ($_GET["active"]=="alert_success"){ $active1="";}else{ $active1="d-none";} } echo $active1;?>">
      <p class="text-white fw-5 h5 m-0 text-center"> <?php
       if(!isset($_SESSION["message"])){
          echo " ";
        }else{
          echo $_SESSION["message"];
       }
       ?></p>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
    </div>
    <div class="alert alert-danger m-0 alert-dismissible bg-danger opacity-75
     <?php if(isset($_GET["active"])){
                 if ($_GET["active"]=="alert_danger"){ $active1="";}else{ $active1="d-none";} } echo $active1; ?>">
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

    <!-- barre de navigation -->
    <nav class="w-100 border border-dark position-fixed z-1 bg-primary">
        <div class="d-inline-block div1"><img src="../assets/IMAGE/LOGO.png" alt="LOGO">
        </div>
        
       <div class="d-inline-block div2 pt-5">
             <ul class="list-inline d-flex justify-content-center onglet">
                <li class="list-inline-item 
                <?php  if(isset($_GET["ch"])){
                 if ($_GET["ch"]=="DASHBOARD"){ $actif="lien";}else{ $actif=" ";} } echo $actif;?>
                "><a href="index.php?ch=DASHBOARD" class="nav-link">DASHBOARD</a>
                </li>

                <li class="list-inline-item
                <?php  if(isset($_GET["ch"])){
                 if ($_GET["ch"]=="PRODUITS"){ $actif="lien";}else{ $actif=" ";} echo $actif;} ?>
                "><a href="index.php?ch=PRODUITS" class="nav-link">PRODUITS</a>
                </li>

                <li class="list-inline-item
                <?php  if(isset($_GET["ch"])){
                 if ($_GET["ch"]=="STOCKS"){ $actif="lien";}else{ $actif=" ";} echo $actif;} ?>
                "><a href="index.php?ch=STOCKS" class="nav-link">STOCKS</a>
                </li>

                <li class="list-inline-item
                <?php  if(isset($_GET["ch"])){
                 if ($_GET["ch"]=="COMMANDES"){ $actif="lien";}else{ $actif=" ";} echo $actif;} ?>
                "><a href="index.php?ch=COMMANDES" class="nav-link">COMMANDES</a>
                </li>

                <li class="list-inline-item
                <?php  if(isset($_GET["ch"])){
                 if ($_GET["ch"]=="UTILISATEURS"){ $actif="lien";}else{ $actif=" ";} echo $actif;} ?>
                "><a href="index.php?ch=UTILISATEURS" class="nav-link">UTILISATEURS</a>
                </li>
        </ul>
       </div>
        <div class="d-inline-block div3 pt-5">
                <div class="d-flex gap-5 justify-content-end">
               <p class="fa fa-bars fa-xl d-none text-white"></p>
                <p class="fa fa-user fa-2xl d-inline-block text-white"></p>
                </div>
        </div>
      <!-- </div>  -->
    </nav>
     <div class="profil border border-1 border-dark pt-2 rounded-4 text-center bg-light z-1 d-none">
           <h4>JUNIOR</h4>
            <p><button type="button" class="btn btn-lg btn-danger marron "><a href="#" class="nav-link text-white fw-5">DECONNEXION</a></button></p>
            <p><button type="button" class="btn btn-lg btn-warning marron "><a href="#" class="nav-link text-white fw-5">INFORMATIONS COMPTE</a></button></p>
            <p><button type="button" class="btn btn-lg btn-info marron"><a href="#" class="nav-link text-white fw-5">MISE A JOUR DE VOTRE PROFIL</a> </button></p>
      </div> 
    <!-- fin de la barre de navigation -->
<!-- DEBUT DE LA PARTIE MAIN-->
     <main class="z-0">


      <!-- DEBUT DE LA PARTIE PRINCIPALE -->
       <?php include "$ch"?>

    <!-- FIN DE LA SECTION PRINCIPALE -->


    <!-- FOOTER -->
 <footer class="bg-dark position-relative py-4">

        <div class="box-container d-flex flex-row justify-content-center">

            <div class="box d-flex flex-column">
            <h3 class="text-warning">Quick links</h3>
            <a href="#" class="text-info"> <i class="fas fa-angle-right"></i> Accueil</a>
            <a href="#" class="text-info"> <i class="fas fa-angle-right"></i>Catalogue</a>
            <a href="#" class="text-info"> <i class="fas fa-angle-right"></i>Commande</a>
            <a href="#" class="text-info"> <i class="fas fa-angle-right"></i>Contact</a>
            </div>

            <div class="box d-flex flex-column">
            <h3 class="text-warning">Extra links</h3>
            <a href="#" class="text-info"> <i class="fas fa-angle-right"></i>Connexion</a>
            <a href="#" class="text-info"> <i class="fas fa-angle-right"></i>Inscription</a>
            <a href="#" class="text-info"> <i class="fas fa-angle-right"></i>Mise a jour</a>
            </div>

            <div class="box d-flex flex-column">
            <h3 class="text-warning ">Contact us</h3>
            <a href="tel:697561272" class="text-info"><i class="fas fa-phone"></i> +237 697 56 12 72 </a>
            <a href="tel:657019268" class="text-info"><i class="fas fa-phone"></i> +237 6 57 01 92 68</a>
            <a href="#" class="text-info"><i class="fas fa-envelope"></i> kjls_fast@gamil.com</a>
            <!-- <a href="https://www.google.com/myplace"><i class="fas fa-map-marker-alt"></i> douala, cameroun- 400104 </a> -->
            </div>

            <div class="box d-flex flex-column">
            <h3 class="text-warning">Follow us</h3>
            <a href="#" class="text-info"><i class="fab fa-facebook-f"></i>facebook</a>
            <a href="#" class="text-info"><i class="fab fa-twitter"></i>twitter</a>
            <a href="#" class="text-info"><i class="fab fa-instagram"></i>instagram</a>
            <a href="#" class="text-info"><i class="fab fa-linkedin"></i>linkedin</a>
            </div>
      </div>
      <div class="text-center text-white">Devolepped by KJLS_FAST  &copy 2025|all rights reserved.</div>
</footer>
    <!-- END FOOTER -->
     </main>

     <!-- modal -->

<div class="modal fade" id="updateStock" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">INFORMATIONS STOCK</h5>
                <button class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
            </div>
            <div class="modal-body">
            <form action="CONTROLLER/stockController.php?action=updateStock" method="POST" class="form-control">
            <div class="py-4">
             <label for="nom" class="form-label">NOM</label>
             <input type="text" id="nom" name="nom" class="form-control" readonly>
            </div>
            <div class="py-4">
             <label for="sous_categorie" class="form-label">SOUS CATEGORIE</label>
             <input type="text" id="sous_categorie" name="sous_categorie" class="form-control" readonly>
            </div>
            <div class="py-4">
             <label for="statut" class="form-label">STATUT</label>
             <input type="text" id="statut" name="statut" class="form-control" readonly>
            </div>
            <div class="py-4">
             <label for="quantite_disponible" class="form-label">QUANTITE EN STOCK</label>
             <input type="text" id="quantite_disponible" name="quantite_disponible" class="form-control" readonly>
            </div>
            <div class="py-4">
             <label for="quantite" class="form-label">QUANTITE</label>
             <input type="number" min="1" max="200" id="quantite" name="quantite" class="form-control" placeholder="Entrer une quantité">
            </div>
            <input type="hidden" id="id_produit" name="id_produit">
            <div class="py-3 d-flex justify-content-evenly">
                <button type="reset" class="btn btn-danger btn-lg text-center" data-bs-dismiss="modal">ANULLER</button>
               <button type="submit" class="btn  btn-success btn-lg text-center">ENVOYER</button>
            </div>
                </form>
            </div>
            <div class="modal-footer">

            </div>
        </div>
    </div>

</div>

     <!-- end modal -->

  
</body>
</html>