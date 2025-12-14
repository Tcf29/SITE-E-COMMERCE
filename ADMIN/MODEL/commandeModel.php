<?php
class Commande{
 private $table_name;
    private $table_id;
    private $bd;
    public function __construct($bd){
        $this->table_name="commande";
        $this->table_id="id_commande";
        $this->bd=$bd;
    } 

    public function insertDatasCommande($id_user,$prix_commande,$status,$pdo=null){
        $sql="insert into $this->table_name set id_user=?,prix_commande=?,status=?";
        $params=array($id_user,$prix_commande,$status);
        if($pdo==null){
          $this->bd->saveBd($sql,$params);   
        }else{
          $this->bd->saveBd($sql,$params,$pdo);
        }
    }
   
     // $pdo est un objet ou parametre qui permet de savoir si il y'a une transaction ou pas
    // si $pdo="" cela veut dire que il n'y a pas de transaction en cours
    public function readCommande($id,$pdo=null){ 
       $sql="select * from $this->table_name where $this->table_id=?";
        $params=array($id);
      if($pdo==null){
          $saveBd=$this->bd->saveBd($sql,$params);  
        }else{
          $saveBd=$this->bd->saveBd($sql,$params,$pdo);
        }  
        $datas=$this->bd->getDatas($saveBd);
       return $datas; 
    }

    public function readAllCommande($pdo=null){
        $sql="select * from $this->table_name";
        $params=null;
      if($pdo==null){
        $saveBd=$this->bd->saveBd($sql,$params);   
        }else{
         $saveBd=$this->bd->saveBd($sql,$params,$pdo);
        }
        $datas=$this->bd->getDatas($saveBd,false);
       return $datas;
    }

    public function updateCommande($id_commande,$status_commande,$pdo=null){
    $sql="update  $this->table_name set status=? where $this->table_id=?";
    $params=array($status_commande,$id_commande);
    if($pdo==null){
        $saveBd=$this->bd->saveBd($sql,$params); 
        }else{
         $saveBd= $this->bd->saveBd($sql,$params,$pdo);
        }
        $datas=$this->bd->getDatas($saveBd);
       return $datas;
    }

    public function countCommande($type,$pdo=null){
      if($type=="TOTAL"){
        $sql="select COUNT($this->table_id) as nombre_total_commande from $this->table_name";
      }else if($type=="EN COURS"){
        $sql="select COUNT($this->table_id) as nombre_total_commande from $this->table_name where status='EN ATTENTE DE PAIEMENT' ";
      }elseif($type=="VALIDE"){
            $sql="select COUNT($this->table_id) as nombre_total_commande from $this->table_name where status='PAYE' ";
      }else{
       $sql="select COUNT($this->table_id) as nombre_total_commande from $this->table_name where status='NON PAYE' ";
      }
        $params=null;
      if($pdo==null){
        $saveBd=$this->bd->saveBd($sql,$params);   
        }else{
         $saveBd=$this->bd->saveBd($sql,$params,$pdo);
        }
        $datas=$this->bd->getDatas($saveBd);
       return $datas;
    } 

    public function afficheCommande($pdo=null){
      $sql="select U.nom,U.email,C.prix_commande,(C.created_at) as date_commande from $this->table_name as C join user as U 
        ON C.id_user=U.id_user where C.status='PAYE' ";
      $params=null;
      if($pdo==null){
        $saveBd=$this->bd->saveBd($sql,$params);   
        }else{
        $saveBd=$this->bd->saveBd($sql,$params,$pdo);
        }
        $datas=$this->bd->getDatas($saveBd,false);
      return $datas;
    }

    public function afficheCommandeUser($id_user,$pdo=null){
      $sql="select * from $this->table_name where id_user=? ORDER BY id_commande ASC";
      $params=array($id_user);
      if($pdo==null){
        $saveBd=$this->bd->saveBd($sql,$params);   
        }else{
        $saveBd=$this->bd->saveBd($sql,$params,$pdo);
        }
        $datas=$this->bd->getDatas($saveBd,false);
      return $datas;
    }
   

    public function getProducts($id_commande,$pdo=null){
      $sql="select P.photo,P.nom,P.prix_produit,SC.nom as nom_sous_categorie,DPC.quantite from produit as P
        JOIN sous_categorie as SC ON P.id_sous_categorie=SC.id_sous_categorie JOIN detail_produit_commande as DPC 
        ON P.id_produit=DPC.id_produit where DPC.id_commande=?";
      $params=array($id_commande);
      if($pdo==null){
        $saveBd=$this->bd->saveBd($sql,$params);   
        }else{
        $saveBd=$this->bd->saveBd($sql,$params,$pdo);
        }
        $datas=$this->bd->getDatas($saveBd,false);
      return $datas;
    }
}
