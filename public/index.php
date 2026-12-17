<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';
Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
function page($vue, $donnees = []) {
    $categories = toutes_les_categories();
    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', ['categories' => $categories], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Hexashop']);
}
Flight::route('/', function () { page('home', ['titre' => 'Accueil']); });
Flight::route('/produits', function () { page('produits', ['titre'=>'Produits','titre_page'=>'Tous les produits','produits'=>tous_les_produits(),'active'=>null,'loopIndex'=>0]); });
Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categorie = categorie_par_id($id);
    if (!$categorie) { Flight::notFound(); return; }
    page('produits', ['titre'=>$categorie['nom'],'titre_page'=>$categorie['nom'],'produits'=>produits_par_categorie($id),'active'=>(int)$id,'loopIndex'=>0]);
});
Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) { Flight::notFound(); return; }
    page('fiche', ['titre'=>$produit['nom'],'produit'=>$produit,'autres'=>produits_similaires($id,$produit['categorie_id'],3)]);
});
Flight::start();
