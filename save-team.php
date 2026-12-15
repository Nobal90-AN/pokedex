<?php
// Étape 7 : POST save-team.php (le formulaire « Enregistrer l'équipe ») enregistre l'équipe, puis redirige.

require __DIR__ . '/src/db.php';
require __DIR__ . '/src/team.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$team = getTeam();

//lire le nom sans les espaces autour, puis valider
$name = trim($_POST['name'] ?? '');
if ($name === '' || mb_strlen($name) > 40 || count($team) === 0) {
    header('Location: my-teams.php?error=1');
    exit;
}

//enregistrer l'équipe, puis ses membres
$db = getDb();

$statement = $db->prepare('INSERT INTO team (name) VALUES (:name)');
$statement->execute(['name' => $name]);
$teamId = (int) $db->lastInsertId();

// une seule requête préparée, exécutée pour chaque Pokémon
$memberStatement = $db->prepare(
    'INSERT INTO team_member (team_id, pokemon_id, position) VALUES (:team_id, :pokemon_id, :position)'
);
foreach ($team as $index => $pokemonId) {
    $memberStatement->execute([
        'team_id' => $teamId,
        'pokemon_id' => $pokemonId,
        'position' => $index + 1,
    ]);
}

// Post/Redirect/Get : un F5 ne renverra pas le formulaire
header('Location: my-teams.php?saved=' . $teamId);
exit;
