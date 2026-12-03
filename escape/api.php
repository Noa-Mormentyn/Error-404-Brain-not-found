<?php
// api.php : choix de la difficulté, génération d'énigmes ALÉATOIRES et vérification des réponses.
// Les solutions restent dans $_SESSION (côté serveur) : le joueur ne les voit jamais.
session_start();
ini_set('display_errors', '0'); // un avertissement PHP ne doit jamais casser la réponse JSON
header('Content-Type: application/json; charset=utf-8');

// Session d'une ancienne version (énigmes sans difficulté) : on repart de zéro
if (isset($_SESSION['enigmes']) && !isset($_SESSION['difficulte'])) {
    unset($_SESSION['enigmes'], $_SESSION['niveau'], $_SESSION['debut']);
}

const NIVEAUX = ['facile' => 1, 'moyen' => 2, 'difficile' => 3];
const NB_PAR_NIVEAU = [1 => 3, 2 => 3, 3 => 4]; // nombre d'énigmes selon la difficulté

/* ---------- Outils ---------- */

function normaliser(string $s): string {
    $s = mb_strtolower(trim($s), 'UTF-8');
    if (function_exists('transliterator_transliterate')) {
        $s = transliterator_transliterate('Any-Latin; Latin-ASCII', $s);
    } else {
        $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
    }
    return preg_replace('/[^a-z0-9]/', '', $s); // enlève espaces, tirets, accents...
}

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function repondre(array $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

function piocher(array $liste) { return $liste[array_rand($liste)]; }

/* ---------- Données du musée ---------- */

function inventions(): array {
    return [
        ['nom' => 'la roue',            'annee' => -3500, 'txt' => 'vers 3500 av. J.-C.', 'desc' => 'Un disque qui facilite le transport'],
        ['nom' => 'la boussole',        'annee' => 1100,  'txt' => 'vers 1100',           'desc' => 'Une aiguille aimantée qui indique le nord'],
        ['nom' => 'l\'imprimerie',      'annee' => 1450,  'txt' => 'vers 1450',           'desc' => 'Des caractères mobiles qui diffusent les livres'],
        ['nom' => 'le microscope',      'annee' => 1590,  'txt' => 'vers 1590',           'desc' => 'Un instrument qui révèle l\'infiniment petit'],
        ['nom' => 'la machine à vapeur','annee' => 1712,  'txt' => '1712',                'desc' => 'Un moteur qui transforme la chaleur en mouvement'],
        ['nom' => 'le téléphone',       'annee' => 1876,  'txt' => '1876',                'desc' => 'Un appareil qui transmet la voix à distance'],
        ['nom' => 'l\'ampoule',         'annee' => 1879,  'txt' => '1879',                'desc' => 'Une source de lumière électrique'],
        ['nom' => 'l\'avion',           'annee' => 1903,  'txt' => '1903',                'desc' => 'Le premier engin à moteur qui vole'],
        ['nom' => 'l\'ordinateur',      'annee' => 1946,  'txt' => '1946',                'desc' => 'Une machine qui calcule électroniquement'],
        ['nom' => 'Internet',           'annee' => 1969,  'txt' => '1969',                'desc' => 'Un réseau qui relie les machines du monde'],
    ];
}

function mots(int $min, int $max): array {
    $tous = ['ROUE','PILE','RADIO','LASER','AVION','TRAIN','ROBOT','MOTEUR','DYNAMO','VACCIN','CAMERA','AMPOULE',
             'BOUSSOLE','TELEPHONE','SATELLITE','ORDINATEUR','IMPRIMERIE','MICROSCOPE','TELEGRAPHE','ELECTRICITE'];
    return array_values(array_filter($tous, fn($m) => strlen($m) >= $min && strlen($m) <= $max));
}

/* ---------- Générateurs d'énigmes ($niv : 1 = facile, 2 = moyen, 3 = difficile) ---------- */

function gen_chrono(int $niv): array {
    $nb = $niv === 3 ? 4 : 3;
    $inv = inventions(); shuffle($inv);
    $choisies = array_slice($inv, 0, $nb);
    $lettres = ['A', 'B', 'C', 'D'];
    $lignes = ''; $dates = []; $indice_dates = 'Dates : ';
    foreach ($choisies as $i => $e) {
        $l = $lettres[$i];
        $lignes .= '<b>' . $l . '</b> : ' . h($e['desc']) . ($niv === 1 ? ' <i>(' . h($e['txt']) . ')</i>' : '') . '<br>';
        $dates[$l] = $e['annee'];
        $indice_dates .= $l . ' = ' . $e['txt'] . ' ; ';
    }
    asort($dates);
    $ordre = array_keys($dates);
    $indice = [
        1 => 'Les dates sont indiquées : classe-les de la plus petite à la plus grande.',
        2 => rtrim($indice_dates, '; '),
        3 => 'La plus ancienne est la lettre ' . $ordre[0] . '.',
    ][$niv];
    return [
        'titre'       => 'La chronologie brouillée',
        'enonce'      => 'Les vitrines ont été mélangées. Classe ces inventions de la plus ANCIENNE à la plus RÉCENTE (ex. : B-A-C).<br><br>' . $lignes,
        'indice'      => $indice,
        'placeholder' => 'Ex. : B-A-C',
        'solution'    => implode('', $ordre),
    ];
}

function gen_cesar(int $niv): array {
    $mot = piocher($niv === 1 ? mots(5, 8) : ($niv === 2 ? mots(5, 12) : mots(8, 12)));
    $d = $niv === 1 ? random_int(1, 3) : ($niv === 2 ? random_int(2, 7) : random_int(3, 25));
    $chiffre = '';
    foreach (str_split($mot) as $c) $chiffre .= chr((ord($c) - 65 + $d) % 26 + 65);
    if ($niv === 3) {
        $enonce = 'Le pare-feu affiche un message chiffré (chiffre de César, <b>décalage inconnu</b>) :<br><br><code class="ce-code">' . $chiffre . '</code><br><br>Le mot décodé est une invention du musée.';
        $indice = 'Le mot commence par la lettre ' . $mot[0] . '. Déduis-en le décalage.';
    } else {
        $claire = chr((ord($chiffre[0]) - 65 - $d + 26) % 26 + 65);
        $enonce = 'Le pare-feu affiche un message chiffré (chiffre de César, décalage de <b>' . $d . '</b>) :<br><br><code class="ce-code">' . $chiffre . '</code><br><br>Le mot décodé est une invention du musée.';
        $indice = 'Recule de ' . $d . ' rangs dans l\'alphabet : la lettre ' . $chiffre[0] . ' devient ' . $claire . '.';
    }
    return ['titre' => 'Le message du terminal', 'enonce' => $enonce, 'indice' => $indice,
            'placeholder' => 'Le mot décodé', 'solution' => strtolower($mot)];
}

function gen_binaire(int $niv): array {
    $mot = piocher($niv === 1 ? mots(4, 5) : ($niv === 2 ? mots(4, 6) : mots(6, 8)));
    $octets = array_map(fn($c) => sprintf('%08b', ord($c)), str_split($mot));
    return [
        'titre'       => 'Le code binaire',
        'enonce'      => 'Le serveur du musée répond en binaire :<br><br><code class="ce-code">' . implode(' ', $octets) . '</code><br><br>Traduis ce message en texte (ASCII).',
        'indice'      => $niv === 3 ? 'Chaque groupe de 8 bits correspond à une lettre majuscule.'
                                    : 'Chaque groupe de 8 bits est une lettre. Exemple : 01000001 = A, 01000010 = B...',
        'placeholder' => 'Le mot en clair',
        'solution'    => strtolower($mot),
    ];
}

function gen_miroir(int $niv): array {
    $mot = piocher($niv === 1 ? mots(4, 6) : ($niv === 2 ? mots(5, 12) : mots(9, 12)));
    return [
        'titre'       => 'Le texte miroir',
        'enonce'      => 'Un écran du hall affiche un mot écrit à l\'envers :<br><br><code class="ce-code">' . strrev($mot) . '</code><br><br>Retrouve l\'invention.',
        'indice'      => $niv === 3 ? 'Le mot commence par la lettre ' . $mot[0] . '.' : 'Lis le mot de droite à gauche.',
        'placeholder' => 'Le mot à l\'endroit',
        'solution'    => strtolower($mot),
    ];
}

function gen_dates(int $niv): array {
    $inv = inventions();
    if ($niv < 3) {
        $inv = array_values(array_filter($inv, fn($e) => $e['annee'] > 0));
        shuffle($inv);
        [$a, $b] = [$inv[0], $inv[1]];
        return [
            'titre'       => 'Le calcul du temps',
            'enonce'      => 'Le verrou temporel demande l\'écart en années entre deux inventions :<br><br>' .
                             ucfirst(h($a['nom'])) . ' : <b>' . $a['annee'] . '</b><br>' .
                             ucfirst(h($b['nom'])) . ' : <b>' . $b['annee'] . '</b><br><br>Combien d\'années les séparent ?',
            'indice'      => 'Soustrais la plus petite année à la plus grande.',
            'placeholder' => 'Un nombre',
            'solution'    => (string)abs($a['annee'] - $b['annee']),
        ];
    }
    // Difficile : 3 inventions dont la roue (avant J.-C.) ; on demande l'écart total
    $roue = $inv[0];
    $autres = array_slice($inv, 1); shuffle($autres);
    $trois = [$roue, $autres[0], $autres[1]]; shuffle($trois);
    $annees = array_column($trois, 'annee');
    $lignes = '';
    foreach ($trois as $e) $lignes .= ucfirst(h($e['nom'])) . ' : <b>' . h($e['txt']) . '</b><br>';
    return [
        'titre'       => 'Le calcul du temps',
        'enonce'      => 'Le verrou temporel demande l\'écart en années entre la plus ANCIENNE et la plus RÉCENTE de ces inventions :<br><br>' . $lignes . '<br>Quel est cet écart ?',
        'indice'      => 'Attention : une date « avant J.-C. » s\'additionne à la date après J.-C. (pas de soustraction directe).',
        'placeholder' => 'Un nombre',
        'solution'    => (string)(max($annees) - min($annees)),
    ];
}

function gen_intrus(int $niv): array {
    $anciens  = ['une amphore', 'une catapulte', 'un papyrus', 'une sandale romaine', 'un aqueduc', 'une lampe à huile', 'un glaive'];
    $modernes = ['un smartphone', 'un drone', 'un ordinateur portable', 'une carte bancaire', 'un casque VR'];
    $nb_anciens = [1 => 3, 2 => 4, 3 => 6][$niv];
    shuffle($anciens);
    $objets = array_slice($anciens, 0, $nb_anciens);
    $pos = random_int(0, $nb_anciens);
    array_splice($objets, $pos, 0, [piocher($modernes)]);
    $liste = '';
    foreach ($objets as $i => $o) $liste .= '<b>' . ($i + 1) . '</b> : ' . h(ucfirst($o)) . '<br>';
    return [
        'titre'       => 'L\'intrus anachronique',
        'enonce'      => 'Dans la vitrine « Antiquité », un objet n\'est pas à sa place. Donne son numéro :<br><br>' . $liste,
        'indice'      => 'Cherche l\'objet qui n\'existait pas il y a 2000 ans.',
        'placeholder' => 'Le numéro de l\'intrus',
        'solution'    => (string)($pos + 1),
    ];
}

function gen_suite(int $niv): array {
    $type = $niv === 1 ? 1 : ($niv === 2 ? random_int(1, 3) : random_int(3, 5));
    $t = [];
    if ($type === 1) {          // +d
        $a = random_int(2, 9); $d = random_int(2, 8);
        for ($i = 0; $i < 5; $i++) $t[] = $a + $i * $d;
        $sol = $a + 5 * $d; $ind = 'On ajoute toujours le même nombre.';
    } elseif ($type === 2) {    // ×r
        $a = random_int(1, 4); $r = random_int(2, 3);
        for ($i = 0; $i < 5; $i++) $t[] = $a * $r ** $i;
        $sol = $a * $r ** 5; $ind = 'On multiplie toujours par le même nombre.';
    } elseif ($type === 3) {    // carrés
        $s = random_int(2, 6);
        for ($i = 0; $i < 5; $i++) $t[] = ($s + $i) ** 2;
        $sol = ($s + 5) ** 2; $ind = 'Ce sont des carrés parfaits.';
    } elseif ($type === 4) {    // type Fibonacci
        $t = [random_int(1, 4), random_int(1, 4)];
        for ($i = 2; $i < 6; $i++) $t[] = $t[$i - 1] + $t[$i - 2];
        $sol = $t[5] + $t[4]; $ind = 'Chaque nombre est la somme des deux précédents.';
    } else {                    // écarts croissants
        $a = random_int(1, 5); $d = random_int(1, 3);
        $t = [$a];
        for ($i = 0; $i < 4; $i++) $t[] = $t[$i] + $d + $i;
        $sol = $t[4] + $d + 4; $ind = 'Regarde la différence entre deux nombres consécutifs : elle augmente de 1 à chaque fois.';
    }
    return [
        'titre'       => 'Le compteur du musée',
        'enonce'      => 'Le compteur de la salle des machines affiche :<br><br><code class="ce-code">' . implode(', ', $t) . ', ...</code><br><br>Quel nombre vient ensuite ?',
        'indice'      => $niv === 3 ? 'Étudie les écarts entre les nombres, ou la somme de termes voisins.' : $ind,
        'placeholder' => 'Le nombre suivant',
        'solution'    => (string)$sol,
    ];
}

function gen_morse(int $niv): array {
    $morse = ['A'=>'.-','B'=>'-...','C'=>'-.-.','D'=>'-..','E'=>'.','F'=>'..-.','G'=>'--.','H'=>'....','I'=>'..','J'=>'.---',
              'K'=>'-.-','L'=>'.-..','M'=>'--','N'=>'-.','O'=>'---','P'=>'.--.','Q'=>'--.-','R'=>'.-.','S'=>'...','T'=>'-',
              'U'=>'..-','V'=>'...-','W'=>'.--','X'=>'-..-','Y'=>'-.--','Z'=>'--..'];
    $mot = piocher($niv === 1 ? mots(4, 5) : ($niv === 2 ? mots(4, 6) : mots(7, 10)));
    $code = implode('&nbsp;&nbsp;/&nbsp;&nbsp;', array_map(fn($c) => $morse[$c], str_split($mot)));
    return [
        'titre'       => 'Le signal morse',
        'enonce'      => 'Le terminal clignote en code morse (les lettres sont séparées par « / ») :<br><br><code class="ce-code">' . $code . '</code><br><br>Quel mot est transmis ?',
        'indice'      => $niv === 1 ? 'Point = signal court, tiret = signal long. Exemples : .- = A, -... = B, --- = O, . = E, .-. = R.'
                                    : 'Point = signal court, tiret = signal long.',
        'placeholder' => 'Le mot décodé',
        'solution'    => strtolower($mot),
    ];
}

/* ---------- Partie ---------- */

function nouvelle_partie(string $difficulte): void {
    $niv = NIVEAUX[$difficulte];
    $types = ['chrono', 'cesar', 'binaire', 'miroir', 'dates', 'intrus', 'suite', 'morse'];
    shuffle($types);
    $enigmes = [];
    foreach (array_slice($types, 0, NB_PAR_NIVEAU[$niv]) as $t) $enigmes[] = call_user_func('gen_' . $t, $niv);
    $_SESSION['enigmes']    = $enigmes;
    $_SESSION['difficulte'] = $difficulte;
    $_SESSION['niveau']     = 0; // nombre d'énigmes déjà réussies
    $_SESSION['debut']      = time();
}

function enigme_publique(int $i): ?array {
    $e = $_SESSION['enigmes'][$i] ?? null;
    if (!$e) return null;
    unset($e['solution']); // la solution ne sort JAMAIS du serveur
    $e['numero'] = $i + 1;
    $e['total']  = count($_SESSION['enigmes']);
    return $e;
}

function etat(): array {
    if (!isset($_SESSION['enigmes'])) return ['choix' => true]; // pas encore de difficulté choisie
    $fini = $_SESSION['niveau'] >= count($_SESSION['enigmes']);
    return [
        'choix'      => false,
        'difficulte' => $_SESSION['difficulte'],
        'niveau'     => $_SESSION['niveau'],
        'termine'    => $fini,
        'enigme'     => $fini ? null : enigme_publique($_SESSION['niveau']),
    ];
}

/* ---------- Routage ---------- */

$action = $_POST['action'] ?? $_GET['action'] ?? 'state';

if ($action === 'state') {
    repondre(etat());
}

if ($action === 'start') {
    $diff = (string)($_POST['difficulte'] ?? '');
    if (!isset(NIVEAUX[$diff])) repondre(['ok' => false, 'message' => 'Difficulté invalide.'], 400);
    nouvelle_partie($diff);
    repondre(['ok' => true] + etat());
}

if ($action === 'reset') { // retour à l'écran de choix de la difficulté
    unset($_SESSION['enigmes'], $_SESSION['difficulte'], $_SESSION['niveau'], $_SESSION['debut']);
    repondre(['ok' => true] + etat());
}

if ($action === 'answer') {
    if (!isset($_SESSION['enigmes'])) repondre(['ok' => false, 'message' => 'Choisis d\'abord une difficulté.'], 403);
    $id      = (int)($_POST['id'] ?? 0);
    $reponse = normaliser((string)($_POST['reponse'] ?? ''));

    // On ne peut répondre qu'à l'énigme en cours
    if ($id !== $_SESSION['niveau'] + 1 || !isset($_SESSION['enigmes'][$id - 1])) {
        repondre(['ok' => false, 'message' => 'Énigme verrouillée.'], 403);
    }

    $solution = normaliser($_SESSION['enigmes'][$id - 1]['solution']);
    if (hash_equals($solution, $reponse)) {
        $_SESSION['niveau']++;
        $data = ['ok' => true] + etat();
        $data['temps'] = $data['termine'] ? time() - $_SESSION['debut'] : null;
        repondre($data);
    }
    repondre(['ok' => false, 'message' => 'Mauvaise réponse, réessaie.']);
}

repondre(['ok' => false, 'message' => 'Action inconnue.'], 400);