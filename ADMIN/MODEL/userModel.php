<?php
class Usersdb{
    private $table_name;
    private $table_id;
    private $bd;
    
    public function __construct($bd){
        $this->table_name="user";
        $this->table_id="id_user";
        $this->bd=$bd;
    } 

    public function insertDatasUser($name,$email,$password,$role,$status,$zone_livraison_livreur,$disponibilite,$pdo=null){
        $sql="insert into $this->table_name set nom=?,email=?,password=?,role=?,status=?,zone_livraison_livreur=?,disponibilite=?";
        $params=array($name,$email,$password,$role,$status,$zone_livraison_livreur,$disponibilite);
        if($pdo==null){
          $this->bd->saveBd($sql,$params);   
        }else{
          $this->bd->saveBd($sql,$params,$pdo);
        }
    }
    public function disabledUser($user_id ,$status="INACTIF",$pdo=null){
        $sql="update $this->table_name set status=? where $this->table_id=?";
        $params=array($status,$user_id);
         if($pdo==null){
          $this->bd->saveBd($sql,$params,false);   
        }else{
          $this->bd->saveBd($sql,$params,$pdo);
        }
    }

    public function activeUser($user_id,$status="ACTIF",$pdo=null){
       $sql="update  $this->table_name set status=? where $this->table_id=?";
        $params=array($status,$user_id);
         if($pdo==null){
          $this->bd->saveBd($sql,$params);  
        }else{
          $this->bd->saveBd($sql,$params,$pdo); 
        }
     }

      public function readUser($id,$pdo=null){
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
    // $pdo est un objet ou parametre qui permet de savoir si il y'a une transaction ou pas
    // si $pdo="" cela veut dire que il n'y a pas de transaction en cours
    public function updateUser($id_user,$nom,$email,$password,$pdo=null){
      $sql="update $this->table_name set nom=?,email=?,password=? where $this->table_id=?";
      $params=array($nom,$email,$password,$id_user);
      if($pdo==null){
        $saveBd=$this->bd->saveBd($sql,$params); 
        }else{
         $saveBd= $this->bd->saveBd($sql,$params,$pdo);
        }
        $datas=$this->bd->getDatas($saveBd);
       return $datas;
    }
// debut inscription 
    public function readAllEmailUsers($pdo=null){
        $sql="select email from $this->table_name";
        $params=null;
       if($pdo==null){
        $saveBd=$this->bd->saveBd($sql,$params); 
        }else{
         $saveBd= $this->bd->saveBd($sql,$params,$pdo);
        }
        $datas=$this->bd->getDatas($saveBd,false);
       return $datas;  
    }
public function readAllUsers($pdo=null){
     $sql="select * from $this->table_name";
        $params=null;
       if($pdo==null){
        $saveBd=$this->bd->saveBd($sql,$params); 
        }else{
         $saveBd= $this->bd->saveBd($sql,$params,$pdo);
        }
        $datas=$this->bd->getDatas($saveBd,false);
       return $datas;  
}
}
