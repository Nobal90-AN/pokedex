<?php
// Étape 5 : transforme les lignes de la base en Pokémon propres, ceux qu'attend le JavaScript.
// Niveaux : ★ facile, ★★ moyen, ★★★ difficile. Fais les TODO dans l'ordre de leurs numéros (le TODO 1 est dans src/db.php, le TODO 5 dans api/pokemon.php).
// toPokemon() et ses petites fonctions sont fournies : c'est le toPokemon() de lundi, écrit en PHP.

const STAT_LABELS = [
    'hp' => 'PV',
    'attack' => 'ATQ',
    'defense' => 'DÉF',
    'special_attack' => 'ATQ SPÉ',
    'special_defense' => 'DÉF SPÉ',
    'speed' => 'VIT',
];

/**
 * Fourni : 7 donne "007".
 */
function formatNumber(int $id): string
{
    return str_pad((string) $id, 3, '0', STR_PAD_LEFT);
}

/**
 * Fourni : 0.5 donne "0,5 m" (virgule à la française).
 */
function formatMeasure(float $value, string $unit): string
{
    return number_format($value, 1, ',', ' ') . ' ' . $unit;
}

/**
 * Fourni : fabrique un Pokémon propre, exactement au format des objets de lundi.
 *
 * @param array $row une ligne de la table pokemon
 * @param array $types [['key' => 'grass', 'label' => 'Plante'], ...]
 * @param string[] $abilities ['Engrais', 'Chlorophylle']
 */
function toPokemon(array $row, array $types, array $abilities): array
{
    $stats = [];
    foreach (STAT_LABELS as $column => $label) {
        $stats[] = [
            'key' => str_replace('_', '-', $column),
            'label' => $label,
            'value' => (int) $row[$column],
        ];
    }

    return [
        'id' => (int) $row['id'],
        'number' => formatNumber((int) $row['id']),
        'name' => $row['name'],
        'types' => $types,
        'height' => formatMeasure((float) $row['height_m'], 'm'),
        'weight' => formatMeasure((float) $row['weight_kg'], 'kg'),
        'abilities' => $abilities,
        'description' => $row['description'],
        'image' => $row['image'],
        'stats' => $stats,
    ];
}

/**
 * Fourni : les capacités de tous les Pokémon, en une seule requête, rangées par Pokémon.
 */
function findAbilitiesById(PDO $db): array
{
    $abilitiesById = [];
    $sql = 'SELECT pa.pokemon_id, a.label
            FROM pokemon_ability pa
            JOIN ability a ON a.ability_key = pa.ability_key
            ORDER BY pa.pokemon_id, pa.slot';
    foreach ($db->query($sql) as $row) {
        $abilitiesById[$row['pokemon_id']][] = $row['label'];
    }
    return $abilitiesById;
}

/**
 * ★ findAllPokemons : tous les Pokémon, du n° 1 au n° 151, chacun au format propre de lundi.
 */
function findAllPokemons(PDO $db): array
{
    $typesById = findTypesById($db);
    $abilitiesById = findAbilitiesById($db);

    $pokemons = [];
    // pour chaque ligne de la table pokemon, triée par id
    foreach ($db->query('SELECT * FROM pokemon ORDER BY id') as $row) {
        $id = $row['id'];
        // fabriquer le Pokémon propre avec ses types et ses capacités (vide si aucun)
        $pokemons[] = toPokemon($row, $typesById[$id] ?? [], $abilitiesById[$id] ?? []);
    }
    return $pokemons;
}

/**
 * ★★ findTypesById : les types de tous les Pokémon, en une seule requête, rangés par Pokémon.
 */
function findTypesById(PDO $db): array
{
    $typesById = [];
    // jointure : la table de liaison pokemon_type + le libellé français de la table type
    $sql = 'SELECT pt.pokemon_id, t.type_key, t.label
            FROM pokemon_type pt
            JOIN type t ON t.type_key = pt.type_key
            ORDER BY pt.pokemon_id, pt.slot';
    foreach ($db->query($sql) as $row) {
        // ranger chaque type dans la case de son Pokémon
        $typesById[$row['pokemon_id']][] = [
            'key' => $row['type_key'],
            'label' => $row['label'],
        ];
    }
    return $typesById;
}

/**
 * ★★★ findPokemon : un seul Pokémon, au format propre, ou null si cet id n'existe pas.
 */
function findPokemon(PDO $db, int $id): ?array
{
    // requête préparée : l'id ne va jamais dans le texte du SQL
    $statement = $db->prepare('SELECT * FROM pokemon WHERE id = :id');
    $statement->execute(['id' => $id]);
    $row = $statement->fetch();

    // aucun Pokémon avec cet id
    if ($row === false) {
        return null;
    }

    return toPokemon($row, findTypesById($db)[$id] ?? [], findAbilitiesById($db)[$id] ?? []);
}
