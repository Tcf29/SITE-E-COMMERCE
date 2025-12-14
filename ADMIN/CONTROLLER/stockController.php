<?php
session_start();
require_once "../SERVICES/service.php";
if(isset($_GET['action'])){
    $action=$_GET['action'];
      if($action=="readAllStock"){
       header ("content-type:application/json");
        try {
        $datas=$stock->readAllStock();
            http_response_code(200);
            echo json_encode($datas);
        } catch (EXCEPTION $e) {
            http_response_code(400);
            echo json_encode("ERROR".$e->getMessage());
        }    
      }
      if($action=="updateStock"){
        try{
        $id_produit=(int)$_POST["id_produit"];
        $quantite=(int)$_POST["quantite"];
        $type_mouvement="ENTREE";
        $transaction=$bd->beginTransaction();
        $mouvementStock->insertDatasMouvement($id_produit,$type_mouvement,$quantite,$transaction);
        $quantite_disponible=$stock->readStock($id_produit,$transaction);
        $stockDisponibleBd=$quantite_disponible->stock_disponible + $quantite;
        $stock->updateStock($id_produit,$stockDisponibleBd,$transaction);
        $bd->commit($transaction);
        $_SESSION["message"]="Stock produit mis à jour avec succès";
        header("location:../index.php?ch=STOCKS&active=alert_success");
        }catch(Exception $e){
            $bd->rollBack($transaction);
            $_SESSION["message"]="ECHEC DE LA MISE A JOUR CAUSE DE". $e->getMessage();
            header("location:../index.php?ch=STOCKS&active=alert_danger");
        }
      }
}
?>