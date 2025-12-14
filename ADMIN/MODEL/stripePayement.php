<?php 
use Stripe\{
    Util,
    Exception,
    };
use Stripe\Checkout\Session;
use Stripe\Stripe;
class Stripepayement{
    public function __construct($keysecret){
       Stripe::setApiKey($keysecret);
    }
    public function createSessionPayement($id_commande,$total_commande){
        $id_commande=(int)$id_commande; 
        $total_commande=(float)$total_commande*100;
      $session = Session::create([
        "payment_method_types"=>['card'],
        "line_items"=>[[
            "price_data"=>[
                "currency"=>"usd",
                "product_data"=>[
               "name"=>"Commande Totale:"
                ],
                "unit_amount"=>$total_commande
            ],
            "quantity"=>1,
        ]],
        "mode"=>"payment",
        "payment_intent_data"=>[
           "metadata"=>[
          "id_commande"=> $id_commande   
        ]
        ],
        "success_url"=>"https://lekeufack.free.nf/E_COMMERCE/pagePrincipaleFronted.php?reponse=success&active=alert_success",
        "cancel_url"=>"https://lekeufack.free.nf/E_COMMERCE/pagePrincipaleFronted.php?reponse=danger&active=alert_danger",
      ]);
      header("Location:".$session->url);
    }
}