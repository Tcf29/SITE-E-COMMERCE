<?php
$session=curl_init("https://lekeufack.free.nf/E_COMMERCE/ADMIN/CONTROLLER/commandeController.php?action=countCommande");
curl_setopt($session,CURLOPT_RETURNTRANSFER,true);
curl_setopt($session,CURLOPT_FOLLOWLOCATION,true);
$datas=curl_exec($session);
$datas=json_decode($datas,true);
curl_close($session);
// var_dump($datas);
// die("merci");
$allCount=$datas;
$session=curl_init("https://lekeufack.free.nf/E_COMMERCE/ADMIN/CONTROLLER/commandeController.php?action=afficheCommande");
curl_setopt($session,CURLOPT_RETURNTRANSFER,true);
curl_setopt($session,CURLOPT_FOLLOWLOCATION,true);
$datas=curl_exec($session);
$datas=json_decode($datas);
curl_close($session);
// var_dump($datas);
// die("merci");
$allCommande=$datas;
?>
<div class="container-fluid py-2" style="min-height:53vh !important">
    <h5 class="text-success py-2 text-center">BIENVENUE DANS VOTRE TABLEAU DE BORD</h5>
    <div class="row gap-3 px-5 justify-content-center">
                 <div class="bg-primary col-md-5 border border-dark rounded-3 border-2 text-white text-center fs-3 py-4" style="height:25vh !important"><i class="fas fa-shopping-cart"></i><p>(<?php 
                 if(!isset($allCount["total"]["nombre_total_commande"])){
                    echo "0";
                    }else{
                 echo $allCount["total"]["nombre_total_commande"]; }?>) Commandes</p></div>
                <div class="bg-warning col-md-5 border border-dark rounded-3 border-2 text-white text-center fs-3 py-4" style="height:25vh !important"><i class="fas fa-spinner fa-spin"></i><p>(<?php 
                if(!isset($allCount["en_cours"]["nombre_total_commande"])){
                    echo "0";
                    }else{
                 echo $allCount["en_cours"]["nombre_total_commande"];}?>) En cours</p></div>
                <div class="bg-success col-md-5 border border-dark rounded-3 border-2 text-white text-center fs-3 py-4" style="height:25vh !important"><i class="fas fa-check-square"></i><p>(<?php 
                if(!isset($allCount["valide"]["nombre_total_commande"])){
                    echo "0";
                    }else{
                echo $allCount["valide"]["nombre_total_commande"];}?>) Validées</p></div>
                <div class="bg-danger  col-md-5 border border-dark rounded-3 border-2 text-white text-center fs-3 py-4" style="height:25vh !important"> <i class="fas fa-times-circle"></i><p>(<?php 
                if(!isset($allCount["annule"]["nombre_total_commande"])){
                    echo "0";
                    }else{
               echo  $allCount["annule"]["nombre_total_commande"];}?>) Annulées</p></div>
    </div>



    <div class="table-responsive fs-sm-2 table-bordered px-2 border border-2 py-2 my-3">
        <h5 class="text-success text-center">Nos commandes validés</h5>
     <table class="table table-striped fs-6">
        <thead>
            <tr>
            <th>NOM CLIENT</th>
            <th>EMAIL CLIENT</th>
            <th>PRIX TOTAL</th>
            <th>DATE</th>
        </tr>
        </thead>
        <tbody>
        <?php if(($allCommande)!=null):
            foreach($allCommande as $commande):
          ?>
          <tr>
       <td class="pt-4"><?=$commande->nom?></td>
        <td class="pt-4"><?=$commande->email?></td>
       <td class="pt-4"><?=$commande->prix_commande?></td>
       <td class="pt-4 status"><?=$commande->date_commande?></td>
      </tr>
      <?php endforeach;?>
      <?php endif;?>      
        </tbody>
     </table>
</div>
</div>