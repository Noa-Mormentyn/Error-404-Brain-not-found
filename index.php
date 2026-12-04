<?php
/*
 * La Boutique du Musée — fiche produit « caméléon ».
 * produit.php?id=300219  (chaussettes)   ·   produit.php?id=342976  (vélo gravel)
 */
declare(strict_types=1);
require __DIR__ . '/catalogue.php';

$catalogue = chargerCatalogue();
if (!$catalogue) {
    exit('Aucun article : placez les fichiers JSON dans le dossier data/.');
}
$id = (string) ($_GET['id'] ?? '');
if (!isset($catalogue[$id])) {
    $id = (string) array_key_first($catalogue);
}
$p = $catalogue[$id];
$profil = profilProduit($p);
$embarque = isset($_GET['embed']);   // ouvert par-dessus le labyrinthe

$e = fn($s): string => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

/* ---------- Données communes, simplifiées pour le JavaScript ---------- */
$modeles = [];
foreach ($p['models'] as $m) {
    if (empty($m['isModelAvailable'])) {
        continue;                                   // coloris en fin de vie : non proposé
    }
    $tailles = [];
    foreach ($m['skus'] as $s) {
        $fin = $s['discountEndDate'] ?? null;
        $tailles[] = [
            'taille' => $s['size'],
            'prix'   => (float) $s['price'],
            'avant'  => $s['previousPrice'] ?? ($s['informativePrices'][0]['value'] ?? null),
            'dispo'  => !empty($s['availability']),
            'finPromo' => $fin ? date('d/m/Y', strtotime($fin)) : null,
        ];
    }
    $modeles[] = [
        'nom'     => $m['webLabel'],
        'couleur' => $m['colors'][0]['colorLabel'] ?? '',
        'hexa'    => $m['colors'][0]['colorHexa'] ?? '#888888',
        'compo'   => $m['composition'] ?? '',
        'images'  => array_column($m['medias']['images']['product'] ?? [], 'url'),
        'tailles' => $tailles,
    ];
}
if (!$modeles) {
    exit('Cet article n’est plus disponible.');
}

<<<<<<< HEAD
$fonctions = [];
foreach ($p['functionalities'] ?? [] as $f) {
    $fonctions[$f['functionalityTitle']] = trim($f['functionalityValue']);
=======
// Inventions historiques exposées
$inventions = [
    ['id' => 'roue', 'nom' => 'La roue', 'date' => 'Vers 3500 av. J.-C.', 'inventeur' => 'Inconnu', 'lieu' => 'Mésopotamie',
     'texte' => "D'abord utilisée par les potiers, la roue est ensuite fixée à des chariots. Elle transforme le transport, l'agriculture et la guerre, et reste à la base de presque toutes les machines."],
    ['id' => 'boussole', 'nom' => 'La boussole', 'date' => 'Entre le IIe s. av. J.-C. et le XIe s.', 'inventeur' => 'Savants chinois', 'lieu' => 'Chine',
     'texte' => "Une aiguille aimantée s'oriente vers le nord magnétique. D'abord employée pour la géomancie, elle devient l'outil indispensable des navigateurs et permet les grandes explorations maritimes."],
    ['id' => 'imprimerie', 'nom' => "L'imprimerie à caractères mobiles", 'date' => 'Vers 1450', 'inventeur' => 'Johannes Gutenberg', 'lieu' => 'Mayence (Allemagne)',
     'texte' => "Des lettres en métal réutilisables, une encre grasse et une presse inspirée des pressoirs à vin : les livres peuvent être reproduits rapidement, ce qui diffuse le savoir dans toute l'Europe."],
    ['id' => 'lunette', 'nom' => 'La lunette astronomique', 'date' => '1608 – 1609', 'inventeur' => 'Hans Lippershey, puis Galilée', 'lieu' => 'Pays-Bas, puis Italie',
     'texte' => "Inventée aux Pays-Bas, la lunette est perfectionnée par Galilée qui la tourne vers le ciel : il découvre les reliefs de la Lune et les satellites de Jupiter."],
    ['id' => 'vapeur', 'nom' => 'La machine à vapeur', 'date' => '1769', 'inventeur' => 'James Watt (après Newcomen)', 'lieu' => 'Écosse',
     'texte' => "En ajoutant un condenseur séparé à la machine de Newcomen, Watt la rend bien plus efficace. La vapeur fait tourner usines, locomotives et bateaux : c'est la révolution industrielle."],
    ['id' => 'telephone', 'nom' => 'Le téléphone', 'date' => '1876', 'inventeur' => 'Alexander Graham Bell', 'lieu' => 'États-Unis',
     'texte' => "Bell dépose le brevet d'un appareil qui transforme la voix en signal électrique. Pour la première fois, on peut converser à distance en temps réel."],
    ['id' => 'ampoule', 'nom' => "L'ampoule à incandescence", 'date' => '1879', 'inventeur' => 'Thomas Edison (et Joseph Swan)', 'lieu' => 'États-Unis / Angleterre',
     'texte' => "Un filament chauffé dans une ampoule sous vide produit une lumière durable. L'éclairage électrique entre dans les maisons et les villes."],
    ['id' => 'avion', 'nom' => "L'avion", 'date' => '17 décembre 1903', 'inventeur' => 'Orville et Wilbur Wright', 'lieu' => 'Kitty Hawk (États-Unis)',
     'texte' => "Le Flyer réalise le premier vol motorisé et contrôlé d'un appareil plus lourd que l'air : 12 secondes et 36 mètres qui ouvrent l'ère de l'aviation."],

    // --- Reliques demandées ---
    ['id' => 'jeux_retro', 'nom' => 'Jeux rétros', 'date' => '1970', 'inventeur' => 'Pionniers du jeu vidéo', 'lieu' => 'États-Unis',
     'texte' => "Les premières bornes d'arcade et consoles de salon font entrer le jeu vidéo dans les foyers. Leurs pixels ont inspiré des générations de créateurs… y compris, peut-être, un certain pingouin."],
    ['id' => 'voiture_volante', 'nom' => 'La voiture volante', 'date' => '2030', 'inventeur' => 'Tesla', 'lieu' => 'États-Unis', 'epoque' => 'futur',
     'texte' => "Un véhicule électrique qui roule sur la route puis décolle à la verticale grâce à ses rotors carénés, pour survoler les embouteillages."],
    ['id' => 'fusion', 'nom' => 'La fusion nucléaire', 'date' => '2036', 'inventeur' => 'Non communiqué', 'lieu' => 'Chine', 'epoque' => 'futur',
     'texte' => "Le principe consiste à fusionner des atomes pour former de l'uranium. Ainsi, elle est réutilisée pour la fission."],
    ['id' => 'tunnel', 'nom' => 'Le tunnel interdimensionnel', 'date' => '2045', 'inventeur' => 'Non communiqué', 'lieu' => 'France', 'epoque' => 'futur',
     'texte' => "Un anneau de confinement ouvre un passage stable vers un univers parallèle. Les premiers voyageurs y ont découvert des villes presque identiques aux nôtres… à quelques détails près."],
    ['id' => 'androide', 'nom' => "L'androïde ménager", 'date' => '2038', 'inventeur' => 'Non communiqué', 'lieu' => 'Chine', 'epoque' => 'futur',
     'texte' => "Un robot humanoïde qui cuisine, range et veille sur la maison. Il apprend les habitudes de chaque membre de la famille pour anticiper leurs besoins."],
    ['id' => 'nevergear', 'nom' => 'Le Nevergear', 'date' => '2035', 'inventeur' => 'Non communiqué', 'lieu' => 'États-Unis', 'epoque' => 'futur',
     'texte' => "Concept dans lequel le joueur se projette dans l'univers de son jeu vidéo favori. Cependant, la défaite du joueur aura des répercussions physiques, pouvant entraîner des séquelles, voire la mort dans les cas les plus graves."],

    // --- Inventions futuristes imaginaires ---
    ['id' => 'jardin', 'nom' => 'Le jardin orbital de poche', 'date' => '2044', 'inventeur' => 'Laboratoire Hoshizora', 'lieu' => 'Japon', 'epoque' => 'futur',
     'texte' => "Une sphère de verre où pousse un écosystème complet en miniature. Conçue pour les colonies lunaires, elle fournit oxygène et fruits à une personne."],
    ['id' => 'babel', 'nom' => 'Le traducteur neuronal Babel', 'date' => '2041', 'inventeur' => 'Dr Elsa Marchetti', 'lieu' => 'Suisse', 'epoque' => 'futur',
     'texte' => "Une oreillette qui traduit instantanément toutes les langues, intonations et traits d'humour compris. Les interprètes en sont devenus… nostalgiques."],
    ['id' => 'cristal', 'nom' => 'Le cristal de mémoire', 'date' => '2043', 'inventeur' => 'Institut Nordlys', 'lieu' => 'Norvège', 'epoque' => 'futur',
     'texte' => "Un quartz synthétique capable de stocker les souvenirs d'une vie entière. En le tenant entre ses mains, on peut les revivre comme au premier jour."],
    ['id' => 'holo', 'nom' => 'Le compagnon holographique', 'date' => '2039', 'inventeur' => 'Studio Aurore', 'lieu' => 'Canada', 'epoque' => 'futur',
     'texte' => "Un petit projecteur donne vie à un personnage de lumière qui converse, joue et rappelle les rendez-vous. Ressent-il vraiment quelque chose ? Les philosophes en débattent encore."],
    ['id' => 'bottes', 'nom' => 'Les bottes antigravité', 'date' => '2046', 'inventeur' => 'Rafael Duarte', 'lieu' => 'Brésil', 'epoque' => 'futur',
     'texte' => "Des semelles à champ magnétique inversé permettent de flotter à quelques centimètres du sol et de bondir par-dessus les obstacles."],
    ['id' => 'nano', 'nom' => 'Les nano-médecins', 'date' => '2042', 'inventeur' => 'Centre Hanbit', 'lieu' => 'Corée du Sud', 'epoque' => 'futur',
     'texte' => "Une gélule libère des milliers de robots microscopiques qui réparent les cellules abîmées, puis se dissolvent sans laisser de trace."],
];

$secrete = ['id' => 'pingouin', 'nom' => 'Relique secrète : le Pingouin Sauteur', 'date' => 'Époque inconnue', 'inventeur' => '???', 'lieu' => '???',
            'texte' => "Une étrange relique venue d'une autre temporalité…", 'secret' => true];

// Placement des reliques : de préférence dans les culs-de-sac (alcôves d'exposition),
// loin du départ et éloignées les unes des autres.
$alcoves = [];
$autres  = [];
for ($y = 0; $y < ROWS; $y++) {
    for ($x = 0; $x < COLS; $x++) {
        if ($x + $y <= 3) {
            continue;
        }
        $nbMurs = substr_count(decbin($grid[$y][$x]), '1');
        if ($nbMurs === 3) {
            $alcoves[] = [$x, $y];
        } else {
            $autres[] = [$x, $y];
        }
    }
>>>>>>> f6c9173110b886e9f42529432c217075114f5529
}
/* Retrouve un bloc technique par un mot de son titre */
$bloc = function (string $mot) use ($fonctions): string {
    foreach ($fonctions as $titre => $texte) {
        if (mb_stripos($titre, $mot) !== false) {
            return $texte;
        }
    }
    return '';
};

/* Guide des tailles et poids par taille, extraits du texte du JSON */
preg_match_all('/^\s*(X{0,2}[SL]|M)\s*:\s*(\d{3})\s*-\s*(\d{3})\s*cm/mu', $bloc('TAILLE'), $mt, PREG_SET_ORDER);
$guide = array_map(fn($x) => ['taille' => $x[1], 'min' => (int) $x[2], 'max' => (int) $x[3]], $mt);

preg_match_all('/^\s*(X{0,2}[SL]|M)\s*:\s*(\d+,\d+)\s*kg/miu', $bloc('POIDS DU VELO'), $mp, PREG_SET_ORDER);
$poids = [];
foreach ($mp as $x) {
    $poids[$x[1]] = $x[2] . ' kg';
}

/* Mesures utiles aux calculateurs (null = le calculateur n'est pas affiché) */
$tout = implode("\n", $fonctions);
$mesures = [];
if (preg_match('#(\d{2})/(\d{2})T#', $tout, $x))                    { $mesures['cassette'] = [(int) $x[1], (int) $x[2]]; }
if (preg_match('/(\d{2})T\s*$/m', $bloc('TRANSMISSION'), $x) || preg_match('/WIDE (\d{2})T/', $tout, $x)) { $mesures['plateau'] = (int) $x[1]; }
if (preg_match('/(\d{2})x(\d{3})\s*mm/i', $bloc('PNEUS'), $x))       { $mesures['pneu'] = [(int) $x[1], 622]; }
if (preg_match('/mini\s*:\s*([\d,.]+)\s*bar.*?maxi\s*:\s*([\d,.]+)\s*bar/su', $bloc('PNEUS'), $x)) {
    $mesures['pression'] = [(float) str_replace(',', '.', $x[1]), (float) str_replace(',', '.', $x[2])];
}
if (preg_match('/(\d{2,3})\s*kg/i', $p['usageRestriction'] ?? '', $x)) { $mesures['chargeMax'] = (int) $x[1]; }

$donnees = json_encode(
    ['id' => $id, 'profil' => $profil, 'modeles' => $modeles, 'guide' => $guide, 'poids' => $poids, 'mesures' => (object) $mesures],
    JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);

$nom = $p['webLabel'];
$note = $p['reviews']['notation'] ?? null;
$nbAvis = $p['reviews']['count'] ?? 0;
$co2 = $p['climateImpactKgCO2e']['total'] ?? null;
$suffixe = $embarque ? '&embed=1' : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $e($nom) ?> — Boutique du Musée</title>
<style>
  * { box-sizing: border-box; }
  body { margin: 0; line-height: 1.55; }
  body.essentiel { --fond:#fbf3e4; --carte:#fff; --texte:#33241a; --doux:#7a6857; --accent:#b4432f; --sur:#fff; --trait:#eadcc2; --rond:22px;
                   font-family: "Trebuchet MS", "Segoe UI", sans-serif; }
  body.technique { --fond:#0d1013; --carte:#161b20; --texte:#e8ecef; --doux:#8e9aa5; --accent:#d9c3a3; --sur:#14100b; --trait:#2a323a; --rond:3px;
                   font-family: "Segoe UI", Roboto, Arial, sans-serif; }
  body { background: var(--fond); color: var(--texte); }
  nav { display:flex; flex-wrap:wrap; gap:10px; align-items:center; padding:12px 16px; background:#1c0f0d; border-bottom:3px solid #d4af37; font-family:Georgia,serif; }
  nav strong { color:#d4af37; letter-spacing:2px; text-transform:uppercase; font-weight:normal; margin-right:auto; }
  nav a { color:#f4ecd8; text-decoration:none; border:1px solid #8f6f1c; padding:5px 12px; font-size:14px; }
  nav a[aria-current], nav a:hover { background:#d4af37; color:#2a1a10; }
  main { margin:0 auto; padding:24px 16px 120px; }
  .essentiel main { max-width:760px; text-align:center; }
  .technique main { max-width:1120px; }
  h1 { margin:6px 0; line-height:1.15; }
  .essentiel h1 { font-size:clamp(28px,6vw,42px); }
  .technique h1 { font-size:clamp(24px,4vw,36px); text-transform:uppercase; letter-spacing:1px; font-weight:600; }
  h2 { font-size:19px; margin:0 0 12px; }
  .technique h2 { text-transform:uppercase; font-size:14px; letter-spacing:2px; color:var(--accent); }
  .sur-titre, .doux { color:var(--doux); font-size:14px; }
  .carte { background:var(--carte); border:1px solid var(--trait); border-radius:var(--rond); padding:20px; margin-top:18px; min-width:0; }
  .grille { display:grid; gap:18px; grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr)); }
  .photo { aspect-ratio:1; width:100%; background:#fff; border-radius:var(--rond); display:flex; align-items:center; justify-content:center; overflow:hidden; color:#777; }
  .essentiel .photo { max-width:380px; margin:14px auto; border-radius:50%; border:8px solid #fff; box-shadow:0 14px 34px rgba(90,50,20,.18); }
  .photo img { width:100%; height:100%; object-fit:contain; }
  .vignettes, .choix { display:flex; flex-wrap:wrap; gap:8px; margin:10px 0; }
  .essentiel .vignettes, .essentiel .choix { justify-content:center; }
  .vignettes button { width:56px; height:56px; padding:2px; background:#fff; }
  .vignettes img { width:100%; height:100%; object-fit:contain; }
  button, input, select { font:inherit; color:inherit; }
  button { cursor:pointer; background:transparent; border:1px solid var(--trait); border-radius:var(--rond); padding:9px 16px; }
  button[aria-pressed="true"] { border-color:var(--accent); box-shadow:0 0 0 2px var(--accent); }
  button:disabled { opacity:.35; cursor:not-allowed; text-decoration:line-through; }
  .principal { background:var(--accent); color:var(--sur); border-color:var(--accent); font-weight:bold; padding:13px 28px; }
  .pastille { width:44px; height:44px; border-radius:50%; padding:0; border:2px solid #bbb; }
  input[type=range] { width:100%; accent-color:var(--accent); }
  input[type=number] { background:transparent; border:1px solid var(--trait); border-radius:var(--rond); padding:8px; width:110px; }
  .prix { font-size:32px; font-weight:bold; }
  .prix s { font-size:17px; color:var(--doux); font-weight:normal; margin-left:8px; }
  .resultat { font-size:19px; margin:10px 0 0; }
  .alerte { color:#ff8a70; }
  table { width:100%; border-collapse:collapse; font-size:14px; }
  td, th { border-bottom:1px solid var(--trait); padding:7px 6px; text-align:left; }
  tr.actif { background:rgba(217,195,163,.16); }
  details { border-bottom:1px solid var(--trait); padding:10px 0; }
  summary { cursor:pointer; font-weight:600; font-size:14px; }
  details p { white-space:pre-line; color:var(--doux); font-size:14px; }
  .chiffres { display:grid; grid-template-columns:repeat(auto-fit,minmax(140px,1fr)); gap:1px; background:var(--trait); border:1px solid var(--trait); margin-top:18px; }
  .chiffres div { background:var(--carte); padding:14px; }
  .chiffres b { display:block; font:600 22px ui-monospace,Consolas,monospace; color:var(--accent); }
  .barre { position:fixed; left:0; right:0; bottom:0; display:flex; flex-wrap:wrap; gap:14px; align-items:center; justify-content:center; padding:12px 16px; background:var(--carte); border-top:1px solid var(--trait); }
  .mention { text-align:center; font-size:12px; color:var(--doux); margin-top:28px; }
  :focus-visible { outline:3px solid #d4af37; outline-offset:2px; }
</style>
</head>
<body class="<?= $e($profil) ?>">

<nav aria-label="Boutique du musée">
  <strong>Boutique du Musée</strong>
  <?php foreach ($catalogue as $cle => $article): ?>
    <a href="produit.php?id=<?= $e($cle) . $suffixe ?>"<?= (string) $cle === $id ? ' aria-current="page"' : '' ?>><?= $e($article['natureLabel'] ?? $article['webLabel']) ?></a>
  <?php endforeach; ?>
  <a href="index.php" id="retour">← Retour au musée</a>
</nav>

<main>
<?php if ($profil === 'essentiel'): /* =================== MOULE « ESSENTIEL » =================== */ ?>

  <div class="sur-titre"><?= $e($p['brandLabel']) ?> · l’invention du quotidien</div>
  <h1>Tes pieds méritent mieux qu’une pièce de musée.</h1>
  <p><?= $e($nom) ?> — 3 paires, majorité coton, pour bien débuter.</p>
  <?php if ($note): ?><div class="doux">★ <?= $e(number_format((float) $note, 1, ',', ' ')) ?>/5 · <?= $e(number_format($nbAvis, 0, ',', ' ')) ?> avis</div><?php endif; ?>

  <div class="photo" id="photo"></div>
  <div class="vignettes" id="vignettes"></div>

  <section class="carte">
    <h2>1. Ta couleur</h2>
    <div class="choix" id="couleurs"></div>
    <div class="doux" id="nomCouleur"></div>

    <h2 style="margin-top:20px">2. Ta pointure</h2>
    <label>Tu chausses du <input type="number" id="pointure" min="30" max="50" placeholder="ex. 40"></label>
    <div class="choix" id="tailles"></div>
    <div class="doux" id="conseilTaille" aria-live="polite"></div>

    <h2 style="margin-top:20px">3. Combien de lots ?</h2>
    <label>Je joue <b id="seancesTxt">2</b> fois par semaine
      <input type="range" id="seances" min="1" max="7" value="2"></label>
    <div class="resultat" id="conseilLots" aria-live="polite"></div>
  </section>

  <section class="grille">
    <?php foreach ($p['productBenefits'] ?? [] as $b): ?>
      <div class="carte">
        <h2><?= $e(mb_strtoupper(mb_substr($b['productBenefitLabel'], 0, 1)) . mb_substr($b['productBenefitLabel'], 1)) ?></h2>
        <div><?= $e($b['productBenefitValue']) ?></div>
      </div>
    <?php endforeach; ?>
  </section>

  <section class="carte">
    <h2>Et à la machine ?</h2>
    <?php foreach ($p['careSymbols'] ?? [] as $c): ?><div><?= $e($c['careSymbolLabel']) ?></div><?php endforeach; ?>
    <p class="doux"><?= $e($p['maintenanceAdv'] ?? '') ?><br><span id="compo"></span></p>
    <?php if ($co2): ?><p class="doux">Impact climat : <?= $e(number_format((float) $co2, 2, ',', ' ')) ?> kg CO₂e</p><?php endif; ?>
  </section>

<?php else: /* =================== MOULE « TECHNIQUE » =================== */ ?>

  <div class="sur-titre"><?= $e($p['brandLabel']) ?> · pièce d’ingénierie · niveau confirmé</div>
  <h1><?= $e($nom) ?></h1>
  <?php if ($note): ?><div class="doux">★ <?= $e(number_format((float) $note, 2, ',', ' ')) ?>/5 · <?= $e($nbAvis) ?> avis</div><?php endif; ?>

  <div class="grille" style="margin-top:16px">
    <div style="min-width:0">
      <div class="photo" id="photo"></div>
      <div class="vignettes" id="vignettes"></div>
    </div>
    <div style="min-width:0">
      <p><?= $e(trim(strip_tags($p['description'] ?? ''))) ?></p>
      <p class="doux"><?= nl2br($e($p['catchline'] ?? '')) ?></p>
      <div class="chiffres">
        <?php foreach ($p['productBenefits'] ?? [] as $b): ?>
          <div><span class="doux"><?= $e($b['productBenefitLabel']) ?></span><br><?= $e($b['productBenefitValue']) ?></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <?php if ($guide): ?>
  <section class="carte">
    <h2>Trouvez votre taille de cadre</h2>
    <label>Votre taille : <b id="hauteurTxt">175</b> cm
      <input type="range" id="hauteur" min="<?= $guide[0]['min'] ?>" max="<?= end($guide)['max'] ?>" value="175"></label>
    <div class="resultat" id="conseilCadre" aria-live="polite"></div>
    <table>
      <tr><th>Cadre</th><th>Cycliste</th><th>Poids du vélo</th></tr>
      <?php foreach ($guide as $g): ?>
        <tr data-t="<?= $e($g['taille']) ?>"><td><?= $e($g['taille']) ?></td><td><?= $g['min'] ?> – <?= $g['max'] ?> cm</td><td><?= $e($poids[$g['taille']] ?? '—') ?></td></tr>
      <?php endforeach; ?>
    </table>
  </section>
  <?php endif; ?>
  <section class="carte">
    <h2>Taille choisie</h2>
    <div class="choix" id="tailles"></div>
    <div class="doux" id="conseilTaille" aria-live="polite"></div>
    <div class="choix" id="couleurs"></div>
    <div class="doux" id="nomCouleur"></div>
  </section>

  <div class="grille">
    <?php if (isset($mesures['plateau'], $mesures['cassette'], $mesures['pneu'])): ?>
    <section class="carte">
      <h2>Simulateur de braquet</h2>
      <label>Cadence : <b id="cadenceTxt">80</b> tr/min<input type="range" id="cadence" min="50" max="110" value="80"></label>
      <label>Pignon arrière : <b id="pignonTxt">21</b> dents<input type="range" id="pignon" min="<?= $mesures['cassette'][0] ?>" max="<?= $mesures['cassette'][1] ?>" value="21"></label>
      <div class="resultat" id="vitesse" aria-live="polite"></div>
      <div class="doux">Estimation théorique : plateau <?= $mesures['plateau'] ?>T, pneu <?= $mesures['pneu'][0] ?> mm.</div>
    </section>
    <?php endif; ?>

    <?php if (isset($mesures['chargeMax'])): ?>
    <section class="carte">
      <h2>Bikepacking : vérifiez la charge</h2>
      <label>Cycliste équipé (kg) <input type="number" id="cycliste" min="30" max="200" value="75"></label><br><br>
      <label>Sacoches et bagages (kg) <input type="number" id="bagages" min="0" max="80" value="10"></label>
      <div class="resultat" id="charge" aria-live="polite"></div>
      <div class="doux"><?= $e($p['usageRestriction'] ?? '') ?></div>
    </section>
    <?php endif; ?>

    <?php if (isset($mesures['pression'])): ?>
    <section class="carte">
      <h2>Pression des pneus (chambre à air)</h2>
      <label>Terrain
        <input type="range" id="terrain" min="0" max="100" value="50" aria-label="De chemin cassant à route"></label>
      <div class="doux">← chemin cassant · route →</div>
      <div class="resultat" id="pression" aria-live="polite"></div>
      <div class="doux">Repère indicatif entre les limites <?= $mesures['pression'][0] ?> et <?= $mesures['pression'][1] ?> bar de la fiche.</div>
    </section>
    <?php endif; ?>
  </div>

  <section class="carte">
    <h2>Fiche technique complète</h2>
    <?php foreach ($fonctions as $titre => $texte): ?>
      <details><summary><?= $e($titre) ?></summary><p><?= $e($texte) ?></p></details>
    <?php endforeach; ?>
    <details><summary>TESTS EN LABORATOIRE ET SUR LE TERRAIN</summary><p><?= $e($p['labTests'] ?? '') ?></p></details>
  </section>

  <section class="carte">
    <h2>Garantie et entretien</h2>
    <p style="white-space:pre-line"><?= $e(preg_replace('/^\d+\s*\n/', '', $p['guarantee'] ?? '')) ?></p>
    <p class="doux"><?= $e($p['maintenanceAdv'] ?? '') ?><br><?= $e($p['storageAdv'] ?? '') ?><br><span id="compo"></span></p>
    <?php if (!empty($p['notice'])): ?><a href="<?= $e($p['notice']) ?>" target="_blank" rel="noopener" style="color:var(--accent)">Notice d’utilisation (PDF)</a><?php endif; ?>
  </section>

<?php endif; ?>
  <div class="mention">Projet scolaire — ce n’est pas un site officiel Decathlon. Prix et stocks issus du fichier de données
    (<?= $e(date('d/m/Y', strtotime($p['freshness']['loaderUpdateDate'] ?? 'now'))) ?>). Aucun achat réel.</div>
</main>

<div class="barre">
  <span class="prix" id="prix"></span>
  <span class="doux" id="promo"></span>
  <button class="principal" id="ajouter"></button>
  <span id="panier" aria-live="polite"></span>
</div>

<script>
const P = <?= $donnees ?>;
</script>
<script>
(() => {
  'use strict';
  const $ = id => document.getElementById(id);
  const essentiel = P.profil === 'essentiel';
  const euros = n => Number(n).toLocaleString('fr-FR', { style: 'currency', currency: 'EUR' });
  const dec = (n, d = 1) => n.toLocaleString('fr-FR', { maximumFractionDigits: d, minimumFractionDigits: d });
  let modele = P.modeles[P.modeles.length - 1], taille = null, lots = 1;

  const bouton = (parent, texte, actif, action) => {
    const b = document.createElement('button');
    b.type = 'button'; b.textContent = texte;
    b.setAttribute('aria-pressed', actif);
    b.addEventListener('click', action);
    parent.appendChild(b);
    return b;
  };

<<<<<<< HEAD
  function image(url) {
    const zone = $('photo');
    zone.textContent = '';
    const img = new Image();
    img.alt = modele.nom;
    img.onerror = () => { zone.textContent = 'Photo indisponible'; };
    if (url) img.src = url; else img.onerror();
    zone.appendChild(img);
=======
  const wrap = mk('div', {
    position: 'relative', width: 'min(960px, 94vw)', aspectRatio: '16 / 10',
    boxShadow: `0 0 0 4px ${INK}, 0 0 0 8px ${GOLD}, 0 0 0 11px ${GOLD_D}, 0 25px 60px rgba(0,0,0,.7)`,
    background: '#000'
  });
  const canvas = mk('canvas', { display: 'block', width: '100%', height: '100%' }, wrap);
  canvas.width = DW; canvas.height = DH;
  const ctx = canvas.getContext('2d');

  mk('div', { fontSize: '13px', color: '#b8a582', textAlign: 'center', marginTop: '22px', maxWidth: '900px', lineHeight: '1.6' }, null,
    'Z / S : avancer / reculer · Q / D : tourner · Entrée : observer la vitrine devant vous · Échap : fermer');

  const overlay = mk('div', { position: 'absolute', inset: '0', display: 'none' }, wrap);

  /* =====================================================================
   * Illustrations des inventions (réutilisées pour vitrines et cartels)
   * ===================================================================== */
  function drawPenguin(c, x, y, s, face = 1, t = 0) {
    c.save(); c.translate(x, y); c.scale(s * face, s);
    const pas = Math.sin(t) * 3;
    c.fillStyle = '#f39c12';
    c.beginPath(); c.ellipse(-6 + pas, 20, 6, 3, 0, 0, Math.PI * 2); c.fill();
    c.beginPath(); c.ellipse(6 - pas, 20, 6, 3, 0, 0, Math.PI * 2); c.fill();
    c.fillStyle = '#111';
    c.beginPath(); c.ellipse(0, 2, 14, 19, 0, 0, Math.PI * 2); c.fill();
    c.fillStyle = '#fff';
    c.beginPath(); c.ellipse(3, 5, 9, 14, 0, 0, Math.PI * 2); c.fill();
    c.fillStyle = '#111';
    c.beginPath(); c.ellipse(-9, 4, 4, 11, 0.25, 0, Math.PI * 2); c.fill();
    c.fillStyle = '#fff';
    c.beginPath(); c.arc(6, -9, 3.2, 0, Math.PI * 2); c.fill();
    c.fillStyle = '#000';
    c.beginPath(); c.arc(7, -9, 1.5, 0, Math.PI * 2); c.fill();
    c.fillStyle = '#f39c12';
    c.beginPath(); c.moveTo(11, -6); c.lineTo(19, -4); c.lineTo(11, -2); c.closePath(); c.fill();
    c.restore();
>>>>>>> f6c9173110b886e9f42529432c217075114f5529
  }

  function galerie() {
    const v = $('vignettes');
    v.textContent = '';
    image(modele.images[0]);
    modele.images.slice(0, 5).forEach((url, i) => {
      const b = bouton(v, '', false, () => image(url));
      b.setAttribute('aria-label', 'Photo ' + (i + 1));
      const img = new Image(); img.src = url; img.alt = ''; b.appendChild(img);
    });
  }

  function couleurs() {
    const zone = $('couleurs');
    zone.textContent = '';
    P.modeles.forEach(m => {
      const b = bouton(zone, '', m === modele, () => {
        const t = taille && taille.taille;
        modele = m;
        taille = m.tailles.find(x => x.taille === t && x.dispo) || null;
        couleurs(); tailles(); galerie();
      });
      b.className = 'pastille';
      b.style.background = m.hexa;
      b.setAttribute('aria-label', m.couleur);
      b.title = m.couleur;
    });
    $('nomCouleur').textContent = 'Coloris : ' + modele.couleur;
    if ($('compo')) $('compo').textContent = modele.compo;
  }

  function tailles() {
    const zone = $('tailles');
    zone.textContent = '';
    modele.tailles.forEach(t => {
      const b = bouton(zone, t.taille, t === taille, () => { taille = t; $('conseilTaille').textContent = ''; tailles(); });
      b.disabled = !t.dispo;
    });
    barre();
  }

  function barre() {
    const s = taille || modele.tailles.find(t => t.dispo) || modele.tailles[0];
    const prix = $('prix');
    prix.textContent = euros(s.prix * lots);
    if (s.avant && s.avant > s.prix) {
      const ancien = document.createElement('s');
      ancien.textContent = euros(s.avant * lots);
      prix.appendChild(ancien);
    }
    $('promo').textContent = s.finPromo ? 'Offre annoncée jusqu’au ' + s.finPromo
      : (essentiel ? `${lots} lot${lots > 1 ? 's' : ''} = ${3 * lots} paires` : '');
    const a = $('ajouter');
    a.textContent = !taille ? (essentiel ? 'Choisis ta taille' : 'Sélectionnez une taille')
      : (essentiel ? 'Hop, dans mon sac !' : `Réserver le cadre ${taille.taille}`);
    a.disabled = !taille;
  }

  /* ---------- Panier de démonstration (gardé dans le navigateur) ---------- */
  const lire = () => { try { return JSON.parse(localStorage.getItem('panierMusee')) || []; } catch { return []; } };
  let panier = lire();
  const afficherPanier = () => {
    const n = panier.reduce((s, a) => s + a.qte, 0);
    $('panier').textContent = n ? `Panier : ${n} article${n > 1 ? 's' : ''}` : '';
  };
  $('ajouter').addEventListener('click', () => {
    panier.push({ id: P.id, couleur: modele.couleur, taille: taille.taille, qte: lots });
    try { localStorage.setItem('panierMusee', JSON.stringify(panier)); } catch { /* stockage bloqué */ }
    afficherPanier();
  });

  /* ---------- Outils du moule « essentiel » ---------- */
  if (essentiel) {
    $('pointure').addEventListener('input', e => {
      const n = parseInt(e.target.value, 10);
      const t = modele.tailles.find(x => { const [a, b] = x.taille.split('/').map(Number); return n >= a && n <= b; });
      taille = t && t.dispo ? t : null;
      tailles();
      $('conseilTaille').textContent = !e.target.value ? '' : !t ? 'Pas de taille pour cette pointure (35 à 46).'
        : t.dispo ? `Prends le ${t.taille}, c’est sélectionné.` : `Le ${t.taille} est épuisé dans ce coloris.`;
    });
    const conseil = () => {
      const s = Number($('seances').value);
      lots = Math.ceil(s / 3);       // une paire propre par séance, 3 paires par lot, une lessive par semaine
      $('seancesTxt').textContent = s;
      $('conseilLots').textContent = `${lots} lot${lots > 1 ? 's' : ''} : une paire propre à chaque séance, avec une lessive par semaine.`;
      barre();
    };
    $('seances').addEventListener('input', conseil);
    conseil();
  }

  /* ---------- Outils du moule « technique » ---------- */
  if ($('hauteur')) {
    const cadre = choisir => {
      const h = Number($('hauteur').value);
      $('hauteurTxt').textContent = h;
      const ok = P.guide.filter(g => h >= g.min && h <= g.max);
      const g = ok[0];            // entre deux tailles : la plus petite, comme le conseille la fiche
      document.querySelectorAll('tr[data-t]').forEach(tr => tr.classList.toggle('actif', !!g && tr.dataset.t === g.taille));
      $('conseilCadre').textContent = !g ? 'Aucune taille conseillée.'
        : `Taille conseillée : ${g.taille}` + (ok.length > 1 ? ` (entre ${g.taille} et ${ok[1].taille}, la plus petite est plus maniable)` : '');
      if (choisir && g) { taille = modele.tailles.find(t => t.taille === g.taille && t.dispo) || null; tailles(); }
    };
    $('hauteur').addEventListener('input', () => cadre(true));
    cadre(false);
  }
  if ($('cadence')) {
    const { plateau, pneu } = P.mesures;
    const tour = Math.PI * (pneu[1] + 2 * pneu[0]) / 1000;        // circonférence de la roue en mètres
    const calc = () => {
      const c = Number($('cadence').value), d = Number($('pignon').value);
      $('cadenceTxt').textContent = c; $('pignonTxt').textContent = d;
      $('vitesse').textContent = `≈ ${dec(c * (plateau / d) * tour * 60 / 1000)} km/h · développement ${dec(plateau / d * tour, 2)} m`;
    };
    $('cadence').addEventListener('input', calc); $('pignon').addEventListener('input', calc); calc();
  }
  if ($('cycliste')) {
    const calc = () => {
      const total = Number($('cycliste').value) + Number($('bagages').value);
      const marge = P.mesures.chargeMax - total;
      $('charge').textContent = marge >= 0 ? `${total} kg : c’est bon, marge de ${marge} kg.` : `${total} kg : limite dépassée de ${-marge} kg.`;
      $('charge').classList.toggle('alerte', marge < 0);
    };
    $('cycliste').addEventListener('input', calc); $('bagages').addEventListener('input', calc); calc();
  }
  if ($('terrain')) {
    const [min, max] = P.mesures.pression;
    const calc = () => { $('pression').textContent = `≈ ${dec(min + (max - min) * $('terrain').value / 100)} bar`; };
    $('terrain').addEventListener('input', calc); calc();
  }

  /* ---------- Retour au labyrinthe sans perdre la visite ---------- */
  if (window.parent !== window) {
    const fermer = () => window.parent.postMessage('fermer-boutique', location.origin);
    $('retour').addEventListener('click', e => { e.preventDefault(); fermer(); });
    window.addEventListener('keydown', e => { if (e.key === 'Escape') fermer(); });
  }

<<<<<<< HEAD
  couleurs(); tailles(); galerie(); afficherPanier();
=======
  function drawStickFigure(c, cx, cy, ang, col) {
    c.save(); c.translate(cx, cy); c.rotate(ang - Math.PI / 2);
    c.strokeStyle = col; c.fillStyle = col; c.lineWidth = 2.2; c.lineCap = 'round';
    c.beginPath(); c.arc(0, 6, 4.5, 0, Math.PI * 2); c.fill();
    c.beginPath();
    c.moveTo(0, 2); c.lineTo(0, -6);
    c.moveTo(-8, 0); c.lineTo(8, 0);
    c.moveTo(0, -6); c.lineTo(-4.5, -11);
    c.moveTo(0, -6); c.lineTo(4.5, -11);
    c.stroke();
    c.restore();
  }

  function drawMinimap() {
    const R = 82, cx = DW - R - 20, cy = R + 20, S = 12;
    ctx.save();
    ctx.beginPath(); ctx.arc(cx, cy, R, 0, Math.PI * 2); ctx.clip();
    ctx.fillStyle = '#8c5b32'; ctx.fillRect(cx - R, cy - R, 2 * R, 2 * R);
    const range = Math.ceil(R / S) + 1, bx = Math.floor(pl.x), by = Math.floor(pl.y);
    ctx.fillStyle = '#3d0e16';
    for (let ty = by - range; ty <= by + range; ty++) {
      for (let tx = bx - range; tx <= bx + range; tx++) {
        if (wallAt(tx, ty)) ctx.fillRect(Math.floor(cx + (tx - pl.x) * S), Math.floor(cy + (ty - pl.y) * S), S + 1, S + 1);
      }
    }
    for (const r of normales) {
      if (r.taken) continue;
      const retro = r.id === 'jeux_retro';
      ctx.fillStyle = retro ? `hsl(${(performance.now() / 8) % 360},100%,62%)` : (r.epoque === 'futur' ? '#7fe6ff' : GOLD);
      ctx.beginPath(); ctx.arc(cx + (r.tx - pl.x) * S, cy + (r.ty - pl.y) * S, retro ? 5.5 + Math.sin(performance.now() / 200) : 4.5, 0, Math.PI * 2); ctx.fill();
    }
    ctx.fillStyle = '#4fe0b0';                                          // boutique
    for (const r of boutiques) ctx.fillRect(cx + (r.tx - pl.x) * S - 4, cy + (r.ty - pl.y) * S - 4, 8, 8);
    ctx.fillStyle = 'rgba(255,240,200,.18)';
    ctx.beginPath(); ctx.moveTo(cx, cy); ctx.arc(cx, cy, R, pl.a - 0.58, pl.a + 0.58); ctx.closePath(); ctx.fill();
    drawStickFigure(ctx, cx, cy, pl.a, '#fff3d6');
    ctx.restore();
    ctx.strokeStyle = INK; ctx.lineWidth = 6; ctx.beginPath(); ctx.arc(cx, cy, R + 2, 0, Math.PI * 2); ctx.stroke();
    ctx.strokeStyle = GOLD; ctx.lineWidth = 3; ctx.beginPath(); ctx.arc(cx, cy, R + 2, 0, Math.PI * 2); ctx.stroke();
    ctx.fillStyle = GOLD; ctx.font = '12px Georgia'; ctx.textAlign = 'center'; ctx.textBaseline = 'top';
    ctx.fillText('N', cx, cy - R - 17);
  }

  function relicInFront() {
    let best = null, bd = Infinity;
    for (const r of relics) {
      if (r.taken) continue;
      const dx = r.tx - pl.x, dy = r.ty - pl.y, d = Math.hypot(dx, dy);
      if (d > 1.35) continue;
      let ang = Math.atan2(dy, dx) - pl.a;
      ang = Math.atan2(Math.sin(ang), Math.cos(ang));
      if (Math.abs(ang) > 0.7 && d > 0.55) continue;
      if (d < bd) { bd = d; best = r; }
    }
    return best;
  }

  function renderScene() {
    render3D();
    ctx.imageSmoothingEnabled = true;
    ctx.drawImage(buf, 0, 0, DW, DH);
    const v = ctx.createRadialGradient(DW / 2, DH / 2, DH * 0.35, DW / 2, DH / 2, DH * 0.85);
    v.addColorStop(0, 'rgba(0,0,0,0)'); v.addColorStop(1, 'rgba(10,4,2,.6)');
    ctx.fillStyle = v; ctx.fillRect(0, 0, DW, DH);

    if (retroGlow && retroGlow.visible) {                              // halo néon de la borne « Jeux rétros »
      const k = DW / RW, t = performance.now() / 1000;
      const gx = retroGlow.x * k, gy = retroGlow.y * k, rad = Math.min(DW * 0.3, Math.max(50, retroGlow.size * k * 1.1));
      ctx.save(); ctx.globalCompositeOperation = 'lighter';
      for (let i = 0; i < 3; i++) {
        const hue = (t * 60 + i * 120) % 360;
        const ox = Math.cos(t * 1.5 + i * 2.1) * rad * 0.15, oy = Math.sin(t * 1.5 + i * 2.1) * rad * 0.1;
        const gr = ctx.createRadialGradient(gx + ox, gy + oy, 0, gx + ox, gy + oy, rad);
        gr.addColorStop(0, `hsla(${hue},100%,60%,.26)`); gr.addColorStop(1, `hsla(${hue},100%,50%,0)`);
        ctx.fillStyle = gr; ctx.fillRect(gx - rad * 1.3, gy - rad * 1.3, rad * 2.6, rad * 2.6);
      }
      ctx.restore();
    }

    const vues = normales.filter(r => r.taken).length;
    panel(18, 18, 230, 56);
    ctx.fillStyle = '#c9b48a'; ctx.font = '11px Georgia'; ctx.textAlign = 'left'; ctx.textBaseline = 'top';
    ctx.fillText('RELIQUES OBSERVÉES', 32, 28);
    ctx.fillStyle = GOLD; ctx.font = '22px Georgia';
    ctx.fillText(`${vues} / ${normales.length}` + (secrete.taken ? '   ★' : ''), 32, 44);

    drawMinimap();

    const r = relicInFront();
    if (r) {
      const txt = r.secret ? 'Entrée — Une minuscule figurine… étrange.' : r.produit ? `Entrée — Boutique : ${r.nom}` : `Entrée — Observer : ${r.nom}`;
      ctx.font = '19px Georgia';
      const w = ctx.measureText(txt).width + 48;
      panel((DW - w) / 2, DH - 78, w, 50);
      ctx.fillStyle = CREAM; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
      ctx.fillText(txt, DW / 2, DH - 53);
    }
    if (toast.text && performance.now() < toast.until) {
      ctx.font = 'italic 18px Georgia';
      const w = ctx.measureText(toast.text).width + 48;
      panel((DW - w) / 2, 96, w, 44);
      ctx.fillStyle = GOLD; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
      ctx.fillText(toast.text, DW / 2, 118);
    }
  }

  function updateCounter() {
    const vues = normales.filter(r => r.taken).length;
    counter.textContent = `Reliques observées : ${vues} / ${normales.length}` + (secrete.taken ? '  ·  ★ Secret trouvé' : '');
  }

  /* =====================================================================
   * Déplacements
   * ===================================================================== */
  const keys = new Set();
  const RAD = 0.22;
  function free(x, y) {
    for (const [ox, oy] of [[-RAD, -RAD], [RAD, -RAD], [-RAD, RAD], [RAD, RAD]]) {
      if (wallAt(Math.floor(x + ox), Math.floor(y + oy))) return false;
    }
    for (const r of relics) {
      if (r.solid && !r.taken && Math.hypot(r.tx - x, r.ty - y) < RAD + 0.3) return false;
    }
    return true;
  }
  function update(dt) {
    const rot = (keys.has('d') ? 1 : 0) - (keys.has('q') ? 1 : 0);
    pl.a += rot * 2.4 * dt;
    const mv = (keys.has('z') ? 1 : 0) - (keys.has('s') ? 1 : 0);
    if (mv) {
      const sp = 2.7 * dt * mv;
      const nx = pl.x + Math.cos(pl.a) * sp, ny = pl.y + Math.sin(pl.a) * sp;
      if (free(nx, pl.y)) pl.x = nx;
      if (free(pl.x, ny)) pl.y = ny;
    }
  }

  /* =====================================================================
   * Écran START
   * ===================================================================== */
  let mode = 'start';  // start | maze | fiche | platform | boutique

  function showStart() {
    overlay.replaceChildren();
    css(overlay, {
      display: 'flex', flexDirection: 'column', alignItems: 'center', justifyContent: 'center', textAlign: 'center',
      background: 'radial-gradient(ellipse at center, rgba(70,22,30,.92) 0%, rgba(18,8,6,.97) 75%)', padding: '20px', boxSizing: 'border-box'
    });
    mk('div', { fontSize: '13px', letterSpacing: '6px', color: '#c9b48a', textTransform: 'uppercase' }, overlay, 'Bienvenue au');
    mk('div', { fontSize: 'clamp(28px, 5vw, 50px)', letterSpacing: '6px', color: GOLD, textTransform: 'uppercase', margin: '8px 0', textShadow: '0 3px 0 #000' }, overlay, 'Musée des Inventions');
    mk('div', { width: '220px', height: '1px', background: GOLD, margin: '6px 0 18px', boxShadow: '0 0 8px rgba(212,175,55,.6)' }, overlay);
    mk('div', { fontStyle: 'italic', color: '#e8d9b5', maxWidth: '560px', lineHeight: '1.6', marginBottom: '26px', fontSize: '15px' }, overlay,
      'Parcourez les galeries, retrouvez les 20 vitrines d’inventions du passé et du futur… et peut-être une relique que personne n’a jamais exposée.');
    const b = goldButton(overlay, 'START', true);
    b.addEventListener('click', startGame);
    mk('div', { fontSize: '13px', color: '#b8a582', marginTop: '22px' }, overlay, '(ou appuyez sur Entrée)');
  }

  function startGame() {
    css(overlay, { display: 'none' }); overlay.replaceChildren();
    keys.clear();
    mode = 'maze';
    showToast('La visite commence. Bonne exploration !');
  }

  /* =====================================================================
   * Boutique : la sous-page produit s'ouvre par-dessus le musée,
   * le labyrinthe et la progression sont conservés.
   * ===================================================================== */
  let cadreBoutique = null, modeAvant = 'maze';
  function ouvrirBoutique(id) {
    if (mode !== 'maze' && mode !== 'start') return;
    modeAvant = mode; mode = 'boutique'; keys.clear();
    cadreBoutique = mk('iframe', { position: 'fixed', inset: '0', width: '100%', height: '100%', border: '0', zIndex: '10', background: '#1c0f0d' });
    cadreBoutique.title = 'Boutique du musée';
    cadreBoutique.addEventListener('load', () => cadreBoutique && cadreBoutique.contentWindow.focus());
    cadreBoutique.src = 'produit.php?embed=1' + (id ? '&id=' + encodeURIComponent(id) : '');
    css(document.body, { overflow: 'hidden' });
  }
  function fermerBoutique() {
    if (!cadreBoutique) return;
    cadreBoutique.remove(); cadreBoutique = null;
    css(document.body, { overflow: '' });
    mode = modeAvant; window.focus();
  }
  window.addEventListener('message', e => {
    if (e.origin === location.origin && e.data === 'fermer-boutique') fermerBoutique();
  });
  const boutonBoutique = goldButton(bar, '🛍 Boutique du musée');
  boutonBoutique.addEventListener('click', () => { boutonBoutique.blur(); ouvrirBoutique(); });

  /* =====================================================================
   * Cartel (fiche) d'une relique
   * ===================================================================== */
  let ficheOuverte = null, ficheAnim = 0;
  function openFiche(r) {
    mode = 'fiche'; ficheOuverte = r; keys.clear();
    overlay.replaceChildren();
    css(overlay, {
      display: 'flex', alignItems: 'center', justifyContent: 'center', flexDirection: 'row',
      background: 'rgba(12,6,4,.78)', padding: '20px', boxSizing: 'border-box', textAlign: 'left'
    });
    const card = mk('div', {
      display: 'flex', gap: '28px', alignItems: 'center', padding: '30px 34px', maxWidth: '720px',
      background: 'linear-gradient(#f7f0de, #ebdfc2)', color: INK,
      boxShadow: `0 0 0 3px ${INK}, 0 0 0 7px ${GOLD}, 0 0 0 9px ${GOLD_D}, 0 18px 40px rgba(0,0,0,.6)`
    }, overlay);
    const retro = r.id === 'jeux_retro', futur = r.epoque === 'futur';
    const ill = mk('canvas', {
      flex: '0 0 auto', width: '190px', height: '190px',
      background: r.secret ? '#e9f3fb' : retro ? '#0b0220' : futur ? '#0a2238' : '#5a121d',
      boxShadow: `0 0 0 3px ${INK}, 0 0 0 7px ${futur ? '#cfd8e0' : GOLD}`
    }, card);
    ill.width = 180; ill.height = 180;
    const c = ill.getContext('2d');
    let ink = futur ? '#7fe6ff' : '#f0cf62';
    if (retro) {
      ink = c.createLinearGradient(0, 0, 180, 180);
      ['#ff2bd6', '#ffe14d', '#3dff8a', '#2bd9ff', '#9b5bff'].forEach((col, i) => ink.addColorStop(i / 4, col));
      c.shadowColor = '#ff2bd6'; c.shadowBlur = 14;
    }
    c.fillStyle = ink; c.strokeStyle = ink; c.lineJoin = 'round'; c.lineCap = 'round';
    ICONS[r.id](c);
    if (retro) {                                                       // halo néon animé autour de la fiche
      const t0 = performance.now();
      ficheAnim = setInterval(() => {
        const h = ((performance.now() - t0) / 8) % 360;
        css(ill, { boxShadow: `0 0 0 3px ${INK}, 0 0 0 7px hsl(${h},100%,60%), 0 0 26px 10px hsla(${h},100%,60%,.7)` });
        css(card, { boxShadow: `0 0 0 3px ${INK}, 0 0 0 7px hsl(${(h + 120) % 360},100%,60%), 0 0 40px 12px hsla(${(h + 120) % 360},100%,60%,.55)` });
      }, 30);
    }
    const txt = mk('div', {}, card);
    mk('div', { fontSize: '12px', textTransform: 'uppercase', letterSpacing: '3px', color: '#7a5e18', marginBottom: '6px' }, txt,
      r.secret ? '★ Relique secrète' : (r.epoque === 'futur' ? 'Relique du futur' : 'Relique historique'));
    mk('h2', { margin: '0 0 12px', fontSize: '26px', fontWeight: 'normal' }, txt, r.nom);
    mk('div', { width: '60px', height: '2px', background: GOLD, marginBottom: '12px' }, txt);
    for (const [k, v] of [['Date', r.date], ['Inventeur', r.inventeur], ['Lieu', r.lieu]]) {
      const line = mk('div', { fontSize: '14px', marginBottom: '3px' }, txt);
      mk('span', { fontVariant: 'small-caps', color: '#7a5e18' }, line, k + ' : ');
      mk('span', {}, line, v);
    }
    mk('p', { margin: '14px 0 16px', fontSize: '15px', lineHeight: '1.55' }, txt, r.texte);
    mk('div', { fontSize: '13px', fontStyle: 'italic', color: '#6b5a44' }, txt,
      r.secret ? 'Entrée : entrer dans la relique et jouer · Échap : plus tard' : 'Entrée ou Échap : reprendre la visite');
  }

  function closeFiche(lancerJeu) {
    clearInterval(ficheAnim);
    const r = ficheOuverte;
    ficheOuverte = null;
    if (r.secret && lancerJeu) { startPlatform(); return; }
    if (!r.secret) {
      r.taken = true;
      if (normales.every(n => n.taken)) {
        showToast(secrete.taken ? 'Visite complète, même la relique secrète !' : 'Toutes les inventions observées… mais un secret demeure peut-être.', 5);
      } else {
        showToast(`« ${r.nom} » ajoutée à votre carnet de visite.`);
      }
    }
    css(overlay, { display: 'none' }); overlay.replaceChildren();
    mode = 'maze';
    updateCounter();
  }

  /* =====================================================================
   * Jeu de plateforme secret : le pingouin
   * ===================================================================== */
  const LEVEL_W = 3000, GROUND = DH - 50;
  const platforms = [
    [0, GROUND, 620, 50], [740, GROUND, 480, 50], [1350, GROUND, 380, 50], [1860, GROUND, 300, 50], [2300, GROUND, 700, 50],
    [430, GROUND - 100, 120, 18], [900, GROUND - 90, 120, 18], [1070, GROUND - 170, 110, 18],
    [1460, GROUND - 110, 120, 18], [1620, GROUND - 190, 100, 18], [1990, GROUND - 100, 100, 18],
    [2140, GROUND - 160, 110, 18], [2480, GROUND - 90, 130, 18]
  ].map(([x, y, w, h]) => ({ x, y, w, h }));
  const FLAG_X = 2860;
  const snow = Array.from({ length: 90 }, () => ({ x: Math.random() * LEVEL_W, y: Math.random() * DH, v: 0.4 + Math.random() * 0.8 }));
  const pg = { x: 60, y: GROUND - 40, w: 28, h: 40, vx: 0, vy: 0, ground: false, face: 1, t: 0 };
  let pctx = null, acc = 0, chutes = 0, gagne = false, jumpQueued = false;

  const resetPenguin = () => Object.assign(pg, { x: 60, y: GROUND - 40, vx: 0, vy: 0, ground: false, face: 1 });

  function startPlatform() {
    mode = 'platform'; gagne = false; chutes = 0; keys.clear(); jumpQueued = false; acc = 0; resetPenguin();
    overlay.replaceChildren();
    css(overlay, { display: 'block', background: '#000', padding: '0' });
    const pc = mk('canvas', { display: 'block', width: '100%', height: '100%' }, overlay);
    pc.width = DW; pc.height = DH;
    pctx = pc.getContext('2d');
  }

  function stopPlatform(reussi) {
    if (reussi) { secrete.taken = true; showToast('★ Relique secrète découverte !', 5); }
    css(overlay, { display: 'none' }); overlay.replaceChildren();
    mode = 'maze'; keys.clear();
    updateCounter();
  }

  const hit = (a, b) => a.x < b.x + b.w && a.x + a.w > b.x && a.y < b.y + b.h && a.y + a.h > b.y;

  function platformStep() {
    if (gagne) return;
    const gauche = keys.has('q'), droite = keys.has('d');
    pg.vx = (droite ? 4.5 : 0) - (gauche ? 4.5 : 0);
    if (pg.vx) { pg.face = pg.vx > 0 ? 1 : -1; pg.t += 0.35; }
    if (jumpQueued && pg.ground) pg.vy = -12;
    jumpQueued = false;
    pg.vy = Math.min(pg.vy + 0.55, 14);
    pg.x = Math.max(0, Math.min(LEVEL_W - pg.w, pg.x + pg.vx));
    for (const p of platforms) if (hit(pg, p)) pg.x = pg.vx > 0 ? p.x - pg.w : p.x + p.w;
    pg.y += pg.vy; pg.ground = false;
    for (const p of platforms) {
      if (!hit(pg, p)) continue;
      if (pg.vy > 0) { pg.y = p.y - pg.h; pg.ground = true; } else pg.y = p.y + p.h;
      pg.vy = 0;
    }
    if (pg.y > DH + 60) { chutes++; resetPenguin(); }
    if (pg.x + pg.w > FLAG_X) gagne = true;
    for (const s of snow) { s.y += s.v; if (s.y > DH) { s.y = -4; s.x = Math.random() * LEVEL_W; } }
  }

  function platformRender() {
    const c = pctx;
    const cam = Math.max(0, Math.min(LEVEL_W - DW, pg.x - DW / 3));
    const sky = c.createLinearGradient(0, 0, 0, DH);
    sky.addColorStop(0, '#7fb0d8'); sky.addColorStop(1, '#e6f2fb');
    c.fillStyle = sky; c.fillRect(0, 0, DW, DH);
    c.fillStyle = 'rgba(255,255,255,.55)';                             // icebergs lointains (parallaxe)
    for (let i = 0; i < 8; i++) {
      const bx = i * 420 - (cam * 0.3) % 420;
      c.beginPath(); c.moveTo(bx, GROUND); c.lineTo(bx + 90, GROUND - 160 - (i % 3) * 30); c.lineTo(bx + 200, GROUND); c.fill();
    }
    c.save(); c.translate(-cam, 0);
    c.fillStyle = '#ffffff';
    for (const s of snow) { c.beginPath(); c.arc(s.x, s.y, 2.2, 0, Math.PI * 2); c.fill(); }
    for (const p of platforms) {
      c.fillStyle = '#f7fcff'; c.fillRect(p.x, p.y, p.w, p.h);
      c.fillStyle = '#bfe0f5'; c.fillRect(p.x, p.y + 6, p.w, p.h - 6);
      c.strokeStyle = '#3d6f99'; c.lineWidth = 2; c.strokeRect(p.x + 1, p.y + 1, p.w - 2, p.h - 2);
    }
    c.fillStyle = INK; c.fillRect(FLAG_X, GROUND - 130, 5, 130);
    c.fillStyle = GOLD;
    c.beginPath(); c.moveTo(FLAG_X + 5, GROUND - 130); c.lineTo(FLAG_X + 58, GROUND - 112); c.lineTo(FLAG_X + 5, GROUND - 94); c.closePath(); c.fill();
    drawPenguin(c, pg.x + pg.w / 2, pg.y + 18, 1, pg.face, pg.ground ? pg.t : 0);
    c.restore();

    c.fillStyle = 'rgba(20,10,8,.8)'; c.fillRect(14, 14, 470, 58);
    c.strokeStyle = GOLD; c.lineWidth = 2; c.strokeRect(15, 15, 468, 56);
    c.fillStyle = GOLD; c.font = '17px Georgia'; c.textAlign = 'left'; c.textBaseline = 'top';
    c.fillText('★ Relique secrète — Le Pingouin Sauteur', 28, 22);
    c.fillStyle = CREAM; c.font = '13px Georgia';
    c.fillText('Q / D : avancer · Z ou Espace : sauter · Échap : quitter', 28, 48);
    c.fillStyle = INK; c.textAlign = 'right'; c.font = '15px Georgia'; c.fillText(`Chutes : ${chutes}`, DW - 20, 22);

    if (gagne) {
      c.fillStyle = 'rgba(20,10,8,.82)'; c.fillRect(0, 0, DW, DH);
      c.fillStyle = GOLD; c.textAlign = 'center'; c.textBaseline = 'middle';
      c.font = '34px Georgia'; c.fillText('Bravo, le pingouin a atteint le drapeau !', DW / 2, DH / 2 - 30);
      c.fillStyle = CREAM; c.font = 'italic 18px Georgia';
      c.fillText('Relique secrète découverte. Entrée : retourner au musée', DW / 2, DH / 2 + 16);
    }
  }

  /* =====================================================================
   * Clavier et boucle principale
   * ===================================================================== */
  // Commandes ZQSD (clavier AZERTY) ; minuscules pour fonctionner aussi avec Verr. Maj
  const touche = e => (e.key.length === 1 ? e.key.toLowerCase() : e.key);
  window.addEventListener('keydown', e => {
    const k = touche(e);
    if (mode === 'boutique') { if (k === 'Escape') fermerBoutique(); return; }
    if (k === 'Enter' || k === ' ') e.preventDefault();
    if (mode === 'start') {
      if (k === 'Enter' && !e.repeat) startGame();
    } else if (mode === 'maze') {
      if (k === 'Enter') { if (!e.repeat) { const r = relicInFront(); if (r) { if (r.produit) ouvrirBoutique(r.produit); else openFiche(r); } } }
      else keys.add(k);
    } else if (mode === 'fiche') {
      if (e.repeat) return;
      if (k === 'Enter') closeFiche(true);
      else if (k === 'Escape') closeFiche(false);
    } else if (mode === 'platform') {
      if (gagne) { if (k === 'Enter' && !e.repeat) stopPlatform(true); return; }
      if (k === 'Escape') { stopPlatform(false); return; }
      if ((k === 'z' || k === ' ') && !e.repeat) jumpQueued = true;
      keys.add(k);
    }
  });
  window.addEventListener('keyup', e => keys.delete(touche(e)));
  window.addEventListener('blur', () => keys.clear());

  let last = performance.now();
  function frame(now) {
    const ms = Math.min(100, now - last); last = now;
    if (mode === 'maze') {
      update(ms / 1000);
      renderScene();
    } else if (mode === 'platform') {
      acc += ms;
      while (acc >= 1000 / 60) { platformStep(); acc -= 1000 / 60; }
      platformRender();
    }
    requestAnimationFrame(frame);
  }

  updateCounter();
  renderScene();       // décor visible derrière l'écran START
  showStart();
  requestAnimationFrame(frame);
>>>>>>> f6c9173110b886e9f42529432c217075114f5529
})();
</script>
</body>
</html>