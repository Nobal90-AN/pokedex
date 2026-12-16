<?php
// Étape 7 : POST save-team.php (le formulaire « Enregistrer l'équipe ») enregistre l'équipe, puis redirige.
// Niveaux : ★ facile, ★★ moyen. Fais les TODO dans l'ordre de leurs numéros (les TODO 3 et 4 sont dans my-teams.php).

require __DIR__ . '/src/db.php';
require __DIR__ . '/src/team.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$team = getTeam();

// 1. Lire et valider : le nom, sans les espaces autour.
$name = trim($_POST['name'] ?? '');
if ($name === '' || mb_strlen($name) > 40 || count($team) === 0) {
    header('Location: my-teams.php?error=1');
    exit;
}

$db = getDb();

// 2. L'équipe, puis l'id que la base vient de lui donner.
$statement = $db->prepare('INSERT INTO team (name) VALUES (:name)');
$statement->execute(['name' => $name]);
$teamId = (int) $db->lastInsertId();

// 3. Un membre par Pokémon, dans l'ordre de l'équipe (position de 1 à 6).
$statement = $db->prepare('INSERT INTO team_member (team_id, pokemon_id, position) VALUES (:team_id, :pokemon_id, :position)');
foreach ($team as $index => $pokemonId) {
    $statement->execute(['team_id' => $teamId, 'pokemon_id' => $pokemonId, 'position' => $index + 1]);
}

// Post/Redirect/Get : recharger la page suivante n'enregistre pas l'équipe une deuxième fois.
header('Location: my-teams.php?saved=' . $teamId);
exit;
