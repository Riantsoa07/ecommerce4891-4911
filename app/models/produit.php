<?php
function tous_les_produits(): array
{
    $requete = Flight::db()->query('SELECT p.*, c.nom AS categorie_nom FROM produit p JOIN categorie c ON c.id=p.categorie_id ORDER BY p.id');
    return $requete->fetchAll();
}
function produits_par_categorie($idCategorie): array
{
    $requete = Flight::db()->prepare('SELECT p.*, c.nom AS categorie_nom FROM produit p JOIN categorie c ON c.id=p.categorie_id WHERE p.categorie_id=? ORDER BY p.id');
    $requete->execute([$idCategorie]);
    return $requete->fetchAll();
}
function derniers_produits($idCategorie, $limite): array
{
    $requete = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id=? ORDER BY id DESC LIMIT ?');
    $requete->bindValue(1, (int)$idCategorie, PDO::PARAM_INT);
    $requete->bindValue(2, (int)$limite, PDO::PARAM_INT);
    $requete->execute();
    return $requete->fetchAll();
}
function fiche_produit($id)
{
    $requete = Flight::db()->prepare('SELECT p.*, c.nom AS categorie_nom FROM produit p JOIN categorie c ON c.id=p.categorie_id WHERE p.id=?');
    $requete->execute([$id]);
    return $requete->fetch();
}
function produits_similaires($id, $categorieId, $limite): array
{
    $requete = Flight::db()->prepare('SELECT * FROM produit WHERE id != ? ORDER BY (categorie_id = ?) DESC, id DESC LIMIT ?');
    $requete->bindValue(1, (int)$id, PDO::PARAM_INT);
    $requete->bindValue(2, (int)$categorieId, PDO::PARAM_INT);
    $requete->bindValue(3, (int)$limite, PDO::PARAM_INT);
    $requete->execute();
    return $requete->fetchAll();
}
