<?php
$id_user=$_SESSION["profil"]["id_user"];
$session=curl_init("https://lekeufack.free.nf/E_COMMERCE/ADMIN/CONTROLLER/commandeController.php?action=afficheCommandeUser&id_user=$id_user");
curl_setopt($session,CURLOPT_RETURNTRANSFER,true);
curl_setopt($session,CURLOPT_FOLLOWLOCATION,true);
$datas=curl_exec($session);
$datas=json_decode($datas);
curl_close($session);
// var_dump($datas);
// die("merci");
$allCommande=$datas;

?>

<div class="container-fluid" style="min-height:53vh !important">
    <div>
        <h6 class="d-inline-block text-success fs-4 text-center client"><u class="text-center">LISTE DES COMMANDES DE <?=$_SESSION["profil"]["nom"]?></u></h6>
   </div>
    <div class="table-responsive fs-sm-2 table-bordered px-2">
     <table class="table table-striped fs-6">
        <thead>
            <tr>
            <th>N°</th>
            <th>Prix</th>
            <th>Status</th>
            <th>Date</th>
            <th>Produits</th>
            <th>Resultat</th>
        </tr>
        </thead>
        <tbody>
        <?php if(($allCommande)!=null):
          $i=1;
            foreach($allCommande as $commande):
          ?>
          <tr class="tr1">
         <td class="pt-4"><?php echo $i; $i+=1;?></td>
       <td class="pt-4 text-nowrap"><?php echo number_format($commande->prix_commande,"0",","," ")." FCFA"?></td>
        <td class="pt-4 text-nowrap"><?=$commande->status?></td>
       <td class="pt-4"><?=$commande->created_at?></td>
       <td class="pt-4"><button class="btn btn-primary btn-sm" onclick="getProduct(<?=(int)$commande->id_commande?>)" data-bs-toggle="modal" data-bs-target="#modalProduct">VOIR</button></td>
         <td class="pt-4 ">
            <?php if(($commande->status=="EN ATTENTE DE PAIEMENT") || ($commande->status=="NON PAYE")){
                 echo "<i class='fas fa-times text-danger'></i>";
            }else{
                echo "<i class='fas fa-check text-success'></i>";}      
                ?>
        </td>
      </tr>
      <?php endforeach;?>
      <?php else:?> 
        
          <tr>
              <td colspan="6" class="text-center text-dark fw-2">AUCUNE COMMANDE ENREGISTREE POUR LE MOMENT</td>
          </tr>
      <?php endif;?>
        </tbody>
     </table>
</div>

</div>