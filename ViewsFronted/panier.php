<?php
$active1="d-none";
?>
 <div class="alert alert-danger m-0 alert-dismissible bg-danger <?php if(isset($_GET["active"])){
     if ($_GET["active"]=="alert_danger_special"){ $active1="";}else{ $active1="d-none";} } echo $active1; ?>">
    <div class="text-white fw-5 h5 text-center">
      <?php
      if(isset($_SESSION["message-special"])):
        foreach($_SESSION["message-special"] as $message):?>
         <p class="text-white fw-5 h5 text-center">
           <?= $message?>
        </p>
        <?php endforeach;?>
        <?php endif; ?>
     </div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
 </div>
 <!-- partir du panier -->
    
<div class="container-fluid" style="min-height:52.8vh !important">

     <h4 class="text-center text-dark panier-title"><u>RECAPITULATIF DES PRODUITS AJOUTES AU PANIER</u></h4>
     <div class="d-flex mt-5 cards mb-3">
                <!-- code php pour automatiser -->
                
                <?php
                if(isset($_SESSION["panier"])):
                    $_SESSION["total_commande"]=0;

            foreach($_SESSION["panier"] as $product):
               ?>
                <form class="card py-3"  method="POST" action="ADMIN/CONTROLLER/produitController.php?action=updatePanier">
                    <img src="ADMIN/FILES/<?=$product["object"]->photo?>" class="promo-img" alt="Promo 1">
                    <h5 class="text-danger fw-5 fs-5 btn-reduction1"><?=strtoupper($product["object"]->nom)?></h5>
                    <input type="hidden" name="id_produit" value="<?=$product["object"]->id_produit?>">
                    <pre class="border border-success rounded-1 text-dark fw-1 fs-5 btn-reduction1">Prix:<span class="text-success fs-5 fw-1"><?=number_format($product["object"]->prix_produit,"0",","," ")?> FCFA</span></pre>
                    <pre class="border border-success rounded-1  text-dark fw-1 fs-5 pb-2 px-1 btn-reduction1">Quantité:<input type="number" min="1" max="100" name="quantite" class="form-control text-success fs-5 fw-1 text-center quantiteParticular" required readonly value="<?=$product["quantite"]?>"></pre>
                    <pre class="border border-success rounded-1  text-dark fw-1 fs-5">Total: <span class="text-success fs-5 fw-1"><?=number_format($product["total-produit"],"0",","," ")?> FCFA</span></pre>
                    <button type="button" class="btn btn-danger btn-sm my-2 deleteParticular"disabled  title="Supprimer le produit"><a href="ADMIN/CONTROLLER/produitController.php?action=deleteProduct&id_produit=<?=$product["object"]->id_produit?>" class="nav-link"><strong>Supprimer</strong></a></button>
                    <button type="button" class="btn btn-primary btn-sm my-2 updateParticular" title="Modifier le produit"><strong>Modifier</strong></button>
                    <button type="submit" class="btn btn-success btn-sm my-2 submitParticular" disabled title="enregistrer les modifications"><strong>Valider</strong></button>
            </form> 
              <?php $_SESSION["total_commande"] +=$product["total-produit"]?> 
              <?php endforeach;?>
      </div>
                <div class="border border-2 rounded-2 text-center bg-light mx-auto w-75 mb-3">
                    <p class="fs-3 fw-1 text-dark btn-reduction1">TOTAL DE LA COMMANDE<span class="text-danger">(FCFA)</span></p>
                    <p class="btn btn-lg btn-dark text-white fs-2  w-75 btn-reduction1"><?=number_format($_SESSION["total_commande"],"0",","," ")?></p>
                </div>
        <div class="row w-25 d-flex flex-row align-items-center gap-3 border border-1 border-light shadow-5 p-3 mb-3 mt-2 bg-light rounded-1 mx-auto" style="width:75% !important">
        <div class="col-md-12 btn btn-info text-white fs-5 text-center"><a href="pagePrincipaleFronted.php?chf=CATALOGUE1" class="nav-link btn-reduction">Ajouter un produit au panier</a></div>
        <div class="col-md-12 btn btn-danger text-white fs-5 text-center"><a href="ADMIN/CONTROLLER/produitController.php?action=viderpanier" class="nav-link btn-reduction">Vider le panier</a></div>
        <div class="col-md-12 btn btn-success text-white fs-5 text-center"><a href="ADMIN/CONTROLLER/commandeController.php?action=commander" class="nav-link btn-reduction">Commander</a></div>   
         </div>      
              <?php else:
                  echo "<div class=\"text-center fs-5 py-3 w-75 mx-auto mb-3  border border-1 border-info rounded-4 my-auto\">";
                echo '<div class="text-dark text-center fw-2 mx-auto panier-rien"> Vous n\'avez pas encore ajouté de produit au panier</div>';
                echo "</div>";
            endif;?>
    <!-- code php pour automatiser -->
        </div>           
</div>


           