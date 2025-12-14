<?php
// phpinfo();
$request=curl_init("https://lekeufack.free.nf/E_COMMERCE/ADMIN/CONTROLLER/produitController.php?action=readAllProduit");
curl_setopt($request,CURLOPT_RETURNTRANSFER,true);
curl_setopt($request,CURLOPT_FOLLOWLOCATION,true);
$datas=curl_exec($request);
// var_dump($datas);
// die("merci");
$datas=json_decode($datas);
curl_close($request);
$all_produits=$datas;
// var_dump($all_users);
// die("merci");
$actif="d-none";
              ?>
    <div class="py-3 d-flex justify-content-between px-2 align-items-center">
        <h6 class="d-inline-block text-success">LISTES DES PRODUITS</h6>
        <button class="btn btn-outline-success  d-inline-block w-50"><a href="index.php?ch=FORMULAIRE_CREATION_PRODUIT" class="nav-link">Ajouter un produit</a></button>
    </div>
<div class="table-responsive fs-sm-2 table-bordered px-2">
     <table class="table table-striped fs-6">
        <thead>
            <tr>
            <th>PHOTO</th>
            <th>NOM</th>
            <th>CATEGORIE</th>
            <th>SOUS CATEGORIE</th>
            <th>PRIX</th>
            <th>STATUS</th>
            <th>ACTIONS</th>
        </tr>
        </thead>
        <tbody>
        <?php if(($all_produits)!=null):
            foreach($all_produits as $produit):
          ?>
          <tr>
       <td><img src="FILES/<?=$produit->photo?>" class="img img-rounded w-25 h-25" style="width:80px !important;height:70px !important;"/></td>
       <td class="pt-4"><?=$produit->nom?></td>
       <td class="pt-4"><?=$produit->nom_categorie?></td>
        <td class="pt-4"><?=$produit->nom_sous_categorie?></td>
       <td class="pt-4"><?=$produit->prix_produit?></td>
       <td class="pt-4 status"><?=$produit->status?></td>
       <td class="text-center">
        <button class="btn btn-sm btn-outline-warning mb-1 btn-actived" title="Activer le produit" onclick="action('ACTIVE',<?=$produit->id_produit?>)"
        <?php if($produit->status=="ACTIF"){
        echo "disabled";
       }?>
        ><i class="fas fa-user-check text-dark"></i></button>
        <button class="btn btn-sm btn-outline-danger mb-1 btn-desactived" title="Desactiver le produit" onclick="action('DESACTIVE',<?=$produit->id_produit?>)"
        <?php if($produit->status=="INACTIF"){
        echo "disabled";
       }?>
        ><i class="fas fa-user-slash text-dark"></i></button>
        <button class="btn btn-sm btn-outline-success mb-1" title="Mettre à jour le produit" disabled ><i class="fas fa-user-edit text-dark"></i></button>
       </td>
      </tr>
      <?php endforeach;?>
      <?php endif;?>      
        </tbody>
     </table>
</div>
    