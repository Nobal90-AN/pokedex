<?php
// Étape 5 ★★★ (bonus) : GET api/pokemon.php?id=25 donne un seul Pokémon propre, en JSON.
//   Réponses : 400 si l'id manque ou n'est pas un nombre entier, 404 si aucun Pokémon n'a cet id.

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/json.php';
require __DIR__ . '/../src/pokemon.php';

// filter_var donne le nombre entier, ou false pour "abc", "1 OR 1=1"…
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false) {
    sendJson(['error' => 'Paramètre id manquant ou invalide.'], 400);
}

$pokemon = findPokemon(getDb(), $id);
if ($pokemon === null) {
    sendJson(['error' => "Aucun Pokémon n'a ce numéro."], 404);
}
sendJson($pokemon);
