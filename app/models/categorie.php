<?php
function toutes_les_categories(): array
{
    $requete = Flight::db()->query('SELECT * FROM categorie ORDER BY id');
    return $requete->fetchAll();
}
function categorie_par_id($id)
{
    $requete = Flight::db()->prepare('SELECT * FROM categorie WHERE id = ?');
    $requete->execute([$id]);
    return $requete->fetch();
}
