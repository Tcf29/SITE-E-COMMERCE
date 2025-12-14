<?php
$request=curl_init("https://lekeufack.free.nf/E_COMMERCE/ADMIN/CONTROLLER/produitController.php?action=readAllProduitCategorie&id_categorie=1");
curl_setopt($request,CURLOPT_RETURNTRANSFER,true);
curl_setopt($request,CURLOPT_FOLLOWLOCATION,true);
$datas=curl_exec($request);
// var_dump($datas);
// die("merci");
$datas=json_decode($datas);
curl_close($request);
$all_produits=$datas;

$tableSousCategorie=[];

if(!$all_produits){

}else{
      foreach($all_produits as $produit){
    $sc=$produit->nom_sous_categorie;
    if(!isset($tableSousCategorie["$sc"])){
        $tableSousCategorie["$sc"]=[];
    }
    $tableSousCategorie["$sc"][]=$produit;
}
}
?>
<!-- debut section inforamtique -->
<div>
    <section>
          <div class="Informatique">
            <div class="infos">
              <h1>La haute gamme de l'informatique</h1>
              <h2>Rtrouvez des produits tels que des laptops, des desktops avec <br>
              tous les périphériques associés </h2>
              <!-- <i class="fa-solid fa-arrow-down fleche"></i> -->
            </div>
        </div>
             <?php if(sizeof($tableSousCategorie)>0):?>
                    
             <?php  if(isset($tableSousCategorie["LAPTOPS"])) : ?>
                
        <div class="section-card my-5 p-4">
            <h2 class="text-center mb-4">Laptops et Desktops</h2>
            <div class="d-flex mt-5 cards">
                
                <!-- code php pour automatiser -->
                <?php foreach($tableSousCategorie["LAPTOPS"] as $product):?>
                <form class="card py-3"  method="POST" action="ADMIN/CONTROLLER/produitController.php?action=ajoutpanier&id_categorie=1&recherche=false">
                    <img src="https://lekeufack.free.nf/E_COMMERCE/ADMIN/FILES/<?=$product->photo?>" class="promo-img" alt="Promo 1">
                    <h5><?=$product->nom?></h5>
                    <?php if (!isset($_SESSION["object-produit"])){
                         $_SESSION["object-produit"]=[];
                        }
                        if(!isset($_SESSION["object-produit"]["$product->id_produit"])){
                            $_SESSION["object-produit"]["$product->id_produit"]=$product;
                        }
                        ?>
                    <input type="hidden" name="id_produit" value="<?=$product->id_produit?>">
                    <p class="new-price"><?=number_format($product->prix_produit,"0",","," ")?> FCFA</p>
                      <label for="quantite"  class="form-label">Quantite</label>
                        <input type="number" min="1" max="100" name="quantite" class="form-control border border-1 border-primary" required placeholder="Entrer une quantite">
                    <button type="submit" class="btne btn-primary">Ajouter au panier</button>
                </form>  
                <?php
             endforeach;?>
                <?php else:
                    echo "<p class='text-center text-info fs-5 fw-5 btn-reduction1'>AUCUN PRODUIT DISPONIBLE DANS CETTE SOUS CATEGORIE POUR LE MOMENT</p>"; 
                endif; ?>

                <!-- code php pour automatiser -->           
            </div>   
        </div>       
            
            <div class="section-card my-5 p-3 h-50">
                <h2 class="text-center mb-4">Périphériques</h2>
                <!-- code php pour automatiser -->
             <?php  if(isset($tableSousCategorie["PERIPHERIQUES"])) : ?>

                <div class="d-flex mt-5 cards">
                 <?php foreach($tableSousCategorie["PERIPHERIQUES"] as $product):?>
                    <form class="card" method="POST" action="ADMIN/CONTROLLER/produitController.php?action=ajoutpanier&id_categorie=1&recherche=false">
                        <img src="https://lekeufack.free.nf/E_COMMERCE/ADMIN/FILES/<?=$product->photo?>" class="promo-img" alt="Promo 1">
                        <h5><?=$product->nom?></h5>
                        <?php if (!isset($_SESSION["object-produit"])){
                         $_SESSION["object-produit"]=[];
                        }
                        if(!isset($_SESSION["object-produit"]["$product->id_produit"])){
                            $_SESSION["object-produit"]["$product->id_produit"]=$product;
                        }
                        ?>
                    <input type="hidden" name="id_produit" value="<?=$product->id_produit?>">
                        <p class="new-price"><?=number_format($product->prix_produit,"0",","," ")?> FCFA</p>
                        <label for="quantite"  class="form-label">Quantite</label>
                        <input type="number" name="quantite" min="1" max="100" class="form-control border border-1 border-primary" required placeholder="Entrer une quantite">
                        <button class="btne btn-primary">Ajouter au panier</button>
                    </form>
                 <?php endforeach?>
           <?php else:
                   echo "<p class='text-center text-info fs-5 fw-5 btn-reduction1'>AUCUN PRODUIT DISPONIBLE DANS CETTE SOUS CATEGORIE POUR LE MOMENT</p>"; 
                endif; ?>
               </div> 
               <!-- code php pour automatiser -->    
           </div>
       <?php else:?>
            <p class='text-center text-info fs-5 fw-5 btn-reduction1'>AUCUN PRODUIT DISPONIBLE DANS CETTE  CATEGORIE POUR LE MOMENT</p>
          
    <?php endif ?>
 </section>
</div>
        <!-- fin de la section informatique -->