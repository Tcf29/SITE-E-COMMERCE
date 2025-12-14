<?php
$requete=curl_init("https://lekeufack.free.nf/E_COMMERCE/ADMIN/CONTROLLER/produitController.php?action=readAllProduits");
curl_setopt($requete,CURLOPT_RETURNTRANSFER,true);
curl_setopt($requete,CURLOPT_FOLLOWLOCATION,true);
$datas=curl_exec($requete);
// var_dump($datas);
// die("merci");
$datas=json_decode($datas);
curl_close($requete);
$all_produits=$datas;
if(!$all_produits){
}else{
    foreach($all_produits as $product){
    if (!isset($_SESSION["object-produit"])){
        $_SESSION["object-produit"]=[];
    }
    if(!isset($_SESSION["object-produit"]["$product->id_produit"])){
        $_SESSION["object-produit"]["$product->id_produit"]=$product;
    }
    }
}
?>
<!-- debut container -->
<div class="container" style="min-height:53vh !important">
   <div>
    <input type="search" class="form-control d-block  me-1 research-special" placeholder="Recherche par nom et prix" required oninput="searchProduct(this.value)">
   </div>

    <div class="d-flex mt-5 cards mb-3" id="results">
        
    </div>
</div>

<!-- fin container -->