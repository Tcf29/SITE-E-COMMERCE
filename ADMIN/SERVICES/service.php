<?php
require_once "../MODEL/dataBase.php";
require_once "vendor/autoload.php";
require_once "../MODEL/userModel.php";
require_once "../MODEL/roleUserModel.php";
require_once "../MODEL/produitModel.php";
require_once "../MODEL/categorieModel.php";
require_once "../MODEL/souscategorie.php";
require_once "../MODEL/mouvementStockModel.php";
require_once "../MODEL/stockModel.php";
require_once "../MODEL/commandeModel.php";
require_once "../MODEL/detail_produit_commandeModel.php";
require_once "../MODEL/paiementModel.php";
require_once "../MODEL/livraisonModel.php";
require_once "package.php";
require_once "../MODEL/stripePayement.php";
$bd=new Database();
$user=new Usersdb($bd);
// $this->bd=new
// commande $this->bd=new database()
$roleUser=new Roleuser($bd);
$produit=new Produit($bd);
$categorie=new Categorie($bd);
$sousCategorie=new Souscategorie($bd);
$mouvementStock=new Mouvementstock($bd);
$stock=new Stock($bd);
$commande=new Commande($bd);
$detailProduitCommande=new Detailproduitcommande($bd);
$paiement=new Paiement($bd);
$pack1=new Package;
$livre1=new Livraison($bd); 
try{
$dotenv=Dotenv\Dotenv::createImmutable(__DIR__,"stripekey.env");
$dotenv->load(); 
}catch(Dotenv\Exception\InvalidPathException $e){
   echo "fichier .env introuvable a cause de ".$e->getMessage();  
}
$StripePayement1= new Stripepayement($_ENV["STRIPE_SECRET_KEY"]);
