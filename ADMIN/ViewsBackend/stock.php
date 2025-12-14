<?php
$session=curl_init("https://lekeufack.free.nf/E_COMMERCE/ADMIN/CONTROLLER/stockController.php?action=readAllStock");
curl_setopt($session,CURLOPT_RETURNTRANSFER,true);
curl_setopt($session,CURLOPT_FOLLOWLOCATION,true);
$datas=curl_exec($session);
$datas=json_decode($datas);
curl_close($session);
// var_dump($datas);
// die("merci");
$allStock=$datas;
?>

<div class="container-fluid" style="min-height:53vh !important">
    <div class="py-3 d-flex justify-content-center px-2  align-items-center">
        <h6 class="d-inline-block text-success fs-4">LISTE DE STOCK DES PRODUITS</h6>
</div>
 

<div class="table-responsive fs-sm-2 table-bordered px-2">
     <table class="table table-striped fs-6">
        <thead>
            <tr>
            <th>PHOTO</th>
            <th>NOM</th>
            <th>SOUS CATEGORIE</th>
            <th>STATUS</th>
            <th>Quantite en stock</th>
            <th>ACTION</th>
        </tr>
        </thead>
        <tbody>
        <?php if($allStock!=null):
            foreach($allStock as $stock):
          ?>
          <tr>
       <td><img src="FILES/<?=$stock->photo?>" class="img img-rounded w-25 h-25" style="width:80px !important;height:70px !important;"/></td>
       <td class="pt-4"><?=$stock->nom?></td>
        <td class="pt-4"><?=$stock->nom_sous_categorie?></td>
       <td class="pt-4 status"><?=$stock->status?></td>
         <td class="pt-4"><?=$stock->stock_disponible?></td>
       <td class="text-center">
        <button class="btn btn-sm btn-outline-success mb-1" title="Mettre à jour le stock" data-bs-toggle="modal" data-bs-target="#updateStock" onclick="infoModal('<?=$stock->nom?>','<?=$stock->nom_sous_categorie?>','<?=$stock->status?>',<?=$stock->stock_disponible?>,<?=$stock->id_produit?>)"><i class="fas fa-user-edit text-dark"></i></button>
       </td>
      </tr>
      <?php endforeach;?>
      <?php endif;?>      
        </tbody>
     </table>
</div>
</div>

