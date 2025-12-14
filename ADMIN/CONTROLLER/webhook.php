<?php
require_once "../SERVICES/service.php";
use Stripe\Webhook;
use Stripe\Event;
try {
    // Lire la payload brute
    $payload = file_get_contents("php://input");
    // Récupérer la signature envoyée par Stripe
    $sig_header = $_SERVER["HTTP_STRIPE_SIGNATURE"] ?? null;
    if (!$sig_header) {
        file_put_contents("webhook.txt", "Signature absente\n", FILE_APPEND);
        http_response_code(400);
        exit("Missing signature"); 
    }
    // Clé secrète du webhook
    $endpoint_secret = $_ENV["END_POINT_SECRET"];    
    // Validation du webhook
    $event = Webhook::constructEvent(
        $payload,
        $sig_header,
        $endpoint_secret
    );
    $mode_paiement = 'CARD';
    // ============================
    // 1) PAIEMENT RÉUSSI
    // ============================
    if ($event->type === "payment_intent.succeeded") {
           $object = $event->data->object;
           $id_commande=$object->metadata["id_commande"];
        // file_put_contents("webhook2.txt", "EVENT TYPE: ".$event."\n");
        // file_put_contents("webhook2.txt", "EVENT TYPE: ".$id_commande."\n");
        $status_paiement = 'PAYE';
        $status_commande = 'PAYE';
        $transaction = $bd->beginTransaction();
        $paiement->updatePaiement($id_commande, $mode_paiement, $status_paiement,$transaction);
        $commande->updateCommande($id_commande, $status_commande, $transaction);

        $allProducts = $detailProduitCommande->readDetailProduitCommande($id_commande, $transaction);

        foreach ($allProducts as $product) {
            $id_produit  = $product->id_produit;
            $quantite    = $product->quantite;
            $type_mvt    = "SORTIE";

            $mouvementStock->insertDatasMouvement($id_produit, $type_mvt, $quantite, $transaction);

            $stockBd = $stock->readStock($id_produit, $transaction);
            $nouveauStock = $stockBd->stock_disponible - $quantite;

            $stock->updateStock($id_produit, $nouveauStock, $transaction);
        }

        $bd->commit($transaction);

        http_response_code(200);
        file_put_contents("checkout.txt","EVENT:".$event->type."\n".$id_commande."\n", FILE_APPEND);
        exit();
    }

    // ============================
    // 2) PAIEMENT ÉCHOUÉ
    // ============================
    if ($event->type === "payment_intent.payment_failed") {
         $object = $event->data->object;
        $id_commande=$object->metadata["id_commande"];
        $status_paiement = "NON PAYE";
        $status_commande = "NON PAYE";
  file_put_contents("webhook3.txt", "EVENT TYPE: ".$event->type."\n");
        $transaction = $bd->beginTransaction();
        $paiement->updatePaiement($id_commande, $mode_paiement, $status_paiement, $transaction);
        $commande->updateCommande($id_commande, $status_commande, $transaction);
        $bd->commit($transaction);

        http_response_code(200);
        exit();
    }

} catch (Exception $e) {

    // Log des erreurs
    // file_put_contents("webhook.txt", "ERROR: ".$e->getMessage()."\n", FILE_APPEND);

    http_response_code(400);
    exit("Webhook error");
}
