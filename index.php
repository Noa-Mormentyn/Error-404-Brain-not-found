<?php
/*
 * Musée des Inventions — Labyrinthe
 * PHP : génération aléatoire du labyrinthe + placement des reliques (à chaque chargement).
 * JavaScript : vue 3D par raycasting (style musée), mini-carte, fiches des reliques,
 *              jeu de plateforme secret.
 * Aucun fichier CSS : tout le style est appliqué depuis JavaScript.
 */
declare(strict_types=1);
require 'catalogue.php';

const COLS = 25;
const ROWS = 17;

// Murs de chaque case : 1 = Nord, 2 = Est, 4 = Sud, 8 = Ouest (15 = case fermée)
$grid    = array_fill(0, ROWS, array_fill(0, COLS, 15));
$visited = array_fill(0, ROWS, array_fill(0, COLS, false));

// Algorithme du « recursive backtracker » (version itérative avec pile)
$dirs  = [[0, -1, 1, 4], [1, 0, 2, 8], [0, 1, 4, 1], [-1, 0, 8, 2]];
$stack = [[0, 0]];
$visited[0][0] = true;

while ($stack) {
    [$x, $y] = end($stack);
    $voisins = [];
    foreach ($dirs as [$dx, $dy, $mur, $murOppose]) {
        $nx = $x + $dx;
        $ny = $y + $dy;
        if ($nx >= 0 && $nx < COLS && $ny >= 0 && $ny < ROWS && !$visited[$ny][$nx]) {
            $voisins[] = [$nx, $ny, $mur, $murOppose];
        }
    }
    if (!$voisins) {
        array_pop($stack);
        continue;
    }
    [$nx, $ny, $mur, $murOppose] = $voisins[random_int(0, count($voisins) - 1)];
    $grid[$y][$x]   &= ~$mur;
    $grid[$ny][$nx] &= ~$murOppose;
    $visited[$ny][$nx] = true;
    $stack[] = [$nx, $ny];
}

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

$secretes = [
    ['id' => 'pingouin', 'nom' => 'Relique secrète : le Pingouin Sauteur', 'date' => 'Époque inconnue', 'inventeur' => '???', 'lieu' => '???',
     'texte' => "Une étrange relique venue d'une autre temporalité…", 'secret' => true, 'jeu' => 'pingouin'],
    ['id' => 'escape', 'nom' => 'Relique secrète : la Salle Close', 'date' => 'Époque inconnue', 'inventeur' => '???', 'lieu' => '???',
     'texte' => "Un minuscule coffret verrouillé. Dès qu'on l'effleure, les murs du musée semblent se refermer tout autour…", 'secret' => true, 'jeu' => 'escape'],
];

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
}
shuffle($alcoves);
shuffle($autres);
$cases = array_merge($alcoves, $autres);

$aPlacer = array_merge($inventions, $secretes);
$reliques = [];
foreach ([5, 4, 3, 2, 0] as $ecartMin) {
    foreach ($cases as [$x, $y]) {
        if (count($reliques) >= count($aPlacer)) {
            break 2;
        }
        $ok = true;
        foreach ($reliques as $r) {
            if (($r['x'] === $x && $r['y'] === $y) || abs($r['x'] - $x) + abs($r['y'] - $y) < $ecartMin) {
                $ok = false;
                break;
            }
        }
        if ($ok) {
            // « solide » : la vitrine bloque le passage (seulement dans une alcôve, pour ne jamais boucher un couloir)
            $solide = substr_count(decbin($grid[$y][$x]), '1') === 3;
            $reliques[] = array_merge($aPlacer[count($reliques)], ['x' => $x, 'y' => $y, 'solide' => $solide]);
        }
    }
}

// Boutique du musée : une vitrine par article de data/*.json, près de l'entrée
$prochesDepart = array_values(array_filter($cases, function (array $c) use ($reliques): bool {
    if ($c[0] + $c[1] < 1) {
        return false;
    }
    foreach ($reliques as $r) {
        if ($r['x'] === $c[0] && $r['y'] === $c[1]) {
            return false;
        }
    }
    return true;
}));
usort($prochesDepart, fn(array $a, array $b): int => ($a[0] + $a[1]) <=> ($b[0] + $b[1]));
$i = 0;
foreach (chargerCatalogue() as $idProduit => $p) {
    if (!isset($prochesDepart[$i * 2])) {
        break;
    }
    [$x, $y] = $prochesDepart[$i * 2];
    $reliques[] = ['id' => 'boutique_' . $idProduit, 'nom' => $p['webLabel'], 'produit' => (string) $idProduit,
                   'icone' => profilProduit($p) === 'technique' ? 'velo' : 'chaussette', 'x' => $x, 'y' => $y, 'solide' => false];
    $i++;
}

$donnees = json_encode(
    ['cols' => COLS, 'rows' => ROWS, 'grid' => $grid, 'relics' => $reliques],
    JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Musée des Inventions — Labyrinthe</title>
</head>
<body>
<script>
const MUSEE = <?= $donnees ?>;
</script>
<script>
(() => {
  'use strict';

  /* =====================================================================
   * Outils et palette
   * ===================================================================== */
  const { cols, rows, grid, relics } = MUSEE;
  const GOLD = '#d4af37', GOLD_D = '#8f6f1c', CREAM = '#f4ecd8', INK = '#2a1a10';
  const DW = 960, DH = 600;          // taille d'affichage
  const RW = 640, RH = 400;          // résolution interne du raycasting
  const TEX = 128;                   // taille des textures
  const css = (el, s) => Object.assign(el.style, s);
  const mk = (tag, s, parent, text) => {
    const e = document.createElement(tag);
    if (s) css(e, s);
    if (text !== undefined) e.textContent = text;
    (parent || document.body).appendChild(e);
    return e;
  };
  const mulberry32 = seed => () => {
    seed |= 0; seed = seed + 0x6D2B79F5 | 0;
    let t = Math.imul(seed ^ seed >>> 15, 1 | seed);
    t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t;
    return ((t ^ t >>> 14) >>> 0) / 4294967296;
  };

  /* =====================================================================
   * Carte en tuiles : chaque case du labyrinthe PHP devient une tuile,
   * chaque mur devient un bloc plein.
   * ===================================================================== */
  const MW = cols * 2 + 1, MH = rows * 2 + 1;
  const map = new Uint8Array(MW * MH).fill(1);
  for (let y = 0; y < rows; y++) {
    for (let x = 0; x < cols; x++) {
      const w = grid[y][x];
      map[(2 * y + 1) * MW + 2 * x + 1] = 0;
      if (!(w & 2)) map[(2 * y + 1) * MW + 2 * x + 2] = 0;
      if (!(w & 4)) map[(2 * y + 2) * MW + 2 * x + 1] = 0;
    }
  }
  const wallAt = (x, y) => x < 0 || y < 0 || x >= MW || y >= MH || map[y * MW + x] === 1;

  relics.forEach(r => {
    r.taken = false;
    r.secret = !!r.secret;
    r.tx = 2 * r.x + 1.5;
    r.ty = 2 * r.y + 1.5;
    r.solid = !!r.solide && !r.secret;
  });
  const normales = relics.filter(r => !r.secret && !r.produit);
  const boutiques = relics.filter(r => r.produit);   // vitrines de la boutique (hors compteur)
  const secretes = relics.filter(r => r.secret);                    // reliques secrètes (pingouin, salle close)
  const nbSecrets = () => secretes.filter(r => r.taken).length;

  const pl = { x: 1.5, y: 1.5, a: (grid[0][0] & 2) ? Math.PI / 2 : 0 };

  /* =====================================================================
   * Mise en page (aucun CSS : tout est appliqué en JavaScript)
   * ===================================================================== */
  css(document.documentElement, { background: '#140b0a' });
  css(document.body, {
    margin: '0', minHeight: '100vh', padding: '18px 10px 24px', boxSizing: 'border-box',
    background: 'radial-gradient(ellipse at top, #42191d 0%, #1c0f0d 55%, #110907 100%)',
    color: CREAM, fontFamily: 'Georgia, "Times New Roman", serif',
    display: 'flex', flexDirection: 'column', alignItems: 'center'
  });
  mk('div', { fontSize: '12px', letterSpacing: '6px', textTransform: 'uppercase', color: '#c9b48a' }, null, 'Exposition permanente');
  mk('h1', {
    margin: '6px 0 2px', fontSize: '34px', fontWeight: 'normal', letterSpacing: '4px', textTransform: 'uppercase',
    color: GOLD, textShadow: '0 2px 0 #000, 0 0 18px rgba(212,175,55,.25)'
  }, null, 'Musée des Inventions');
  mk('div', { color: '#c9b48a', fontStyle: 'italic', margin: '0 0 14px' }, null, '— ✦ Reliques de toutes les temporalités ✦ —');

  const bar = mk('div', { display: 'flex', gap: '22px', alignItems: 'center', margin: '0 0 16px' });
  const goldButton = (parent, label, big) => {
    const b = mk('button', {
      font: 'inherit', fontSize: big ? '22px' : '15px', letterSpacing: big ? '6px' : '1px',
      padding: big ? '14px 46px' : '8px 18px', cursor: 'pointer',
      color: GOLD, background: 'rgba(20,10,8,.6)', border: `2px solid ${GOLD}`,
      boxShadow: 'inset 0 0 0 3px rgba(20,10,8,.9), inset 0 0 0 4px rgba(212,175,55,.5)',
      transition: 'background .15s, color .15s'
    }, parent, label);
    b.addEventListener('mouseenter', () => css(b, { background: GOLD, color: INK }));
    b.addEventListener('mouseleave', () => css(b, { background: 'rgba(20,10,8,.6)', color: GOLD }));
    return b;
  };
  goldButton(bar, '↻ Nouveau labyrinthe').addEventListener('click', () => location.reload());
  const counter = mk('span', { fontSize: '15px', color: '#e8d9b5' }, bar);

  const wrap = mk('div', {
    position: 'relative', width: 'min(960px, 94vw)', aspectRatio: '16 / 10',
    boxShadow: `0 0 0 4px ${INK}, 0 0 0 8px ${GOLD}, 0 0 0 11px ${GOLD_D}, 0 25px 60px rgba(0,0,0,.7)`,
    background: '#000'
  });
  const canvas = mk('canvas', { display: 'block', width: '100%', height: '100%' }, wrap);
  canvas.width = DW; canvas.height = DH;
  const ctx = canvas.getContext('2d');

  mk('div', { fontSize: '13px', color: '#b8a582', textAlign: 'center', marginTop: '22px', maxWidth: '900px', lineHeight: '1.6' }, null,
    'Z / S : avancer / reculer · Q / D : tourner · Entrée : observer la vitrine devant vous · E : carte du musée · Échap : fermer');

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
  }

  // Chaque icône dessine dans un carré de 180 × 180 avec la couleur courante
  const ICONS = {
    roue(c) {
      c.beginPath(); c.arc(90, 90, 62, 0, Math.PI * 2); c.lineWidth = 8; c.stroke();
      c.lineWidth = 4; c.beginPath();
      for (let i = 0; i < 8; i++) { const a = i * Math.PI / 4; c.moveTo(90, 90); c.lineTo(90 + Math.cos(a) * 58, 90 + Math.sin(a) * 58); }
      c.stroke(); c.beginPath(); c.arc(90, 90, 11, 0, Math.PI * 2); c.fill();
    },
    boussole(c) {
      c.lineWidth = 5; c.beginPath(); c.arc(90, 90, 64, 0, Math.PI * 2); c.stroke();
      c.lineWidth = 1.5; c.beginPath(); c.arc(90, 90, 50, 0, Math.PI * 2); c.stroke();
      c.font = 'bold 15px Georgia'; c.textAlign = 'center'; c.textBaseline = 'middle';
      c.fillText('N', 90, 34); c.fillText('S', 90, 146); c.fillText('E', 146, 90); c.fillText('O', 34, 90);
      c.beginPath(); c.moveTo(90, 46); c.lineTo(100, 90); c.lineTo(80, 90); c.closePath(); c.fill();
      c.lineWidth = 2; c.beginPath(); c.moveTo(90, 134); c.lineTo(100, 90); c.lineTo(80, 90); c.closePath(); c.stroke();
      c.beginPath(); c.arc(90, 90, 4, 0, Math.PI * 2); c.fill();
    },
    imprimerie(c) {
      c.lineWidth = 5;
      c.strokeRect(36, 22, 108, 14); c.strokeRect(30, 146, 120, 14);
      c.beginPath(); c.moveTo(44, 36); c.lineTo(44, 146); c.moveTo(136, 36); c.lineTo(136, 146); c.stroke();
      c.lineWidth = 3; c.beginPath(); c.moveTo(90, 36);
      for (let i = 0; i < 6; i++) c.lineTo(i % 2 ? 84 : 96, 42 + i * 8);
      c.lineTo(90, 92); c.moveTo(60, 60); c.lineTo(120, 60); c.stroke();
      c.fillRect(58, 92, 64, 10);
      c.lineWidth = 2; c.strokeRect(54, 112, 72, 30);
      c.beginPath(); for (let i = 0; i < 4; i++) { c.moveTo(60, 119 + i * 6); c.lineTo(i === 3 ? 100 : 120, 119 + i * 6); } c.stroke();
    },
    lunette(c) {
      c.save(); c.translate(90, 72); c.rotate(-0.45);
      c.lineWidth = 4;
      c.beginPath(); c.moveTo(-70, -9); c.lineTo(60, -14); c.lineTo(60, 14); c.lineTo(-70, 9); c.closePath(); c.stroke();
      c.fillRect(56, -17, 10, 34); c.fillRect(-76, -8, 8, 16);
      c.beginPath(); c.moveTo(-20, -11); c.lineTo(-20, 11); c.moveTo(20, -12); c.lineTo(20, 12); c.stroke();
      c.restore();
      c.lineWidth = 4; c.beginPath();
      c.moveTo(90, 78); c.lineTo(55, 160); c.moveTo(90, 78); c.lineTo(125, 160); c.moveTo(90, 78); c.lineTo(92, 162); c.stroke();
    },
    vapeur(c) {
      c.lineWidth = 4;
      c.strokeRect(30, 70, 90, 50); c.fillRect(48, 40, 16, 30);
      c.beginPath(); c.arc(140, 120, 26, 0, Math.PI * 2); c.stroke();
      c.beginPath(); c.arc(140, 120, 5, 0, Math.PI * 2); c.fill();
      c.beginPath(); for (let i = 0; i < 6; i++) { const a = i * Math.PI / 3; c.moveTo(140, 120); c.lineTo(140 + Math.cos(a) * 24, 120 + Math.sin(a) * 24); } c.stroke();
      c.strokeRect(84, 82, 30, 14); c.beginPath(); c.moveTo(114, 89); c.lineTo(140, 108); c.stroke();
      c.fillRect(20, 120, 150, 8);
      c.lineWidth = 3;
      [[56, 28, 9], [68, 16, 11], [84, 8, 8]].forEach(([x, y, r]) => { c.beginPath(); c.arc(x, y, r, 0, Math.PI * 2); c.stroke(); });
    },
    telephone(c) {
      c.lineWidth = 4;
      c.beginPath(); c.ellipse(78, 152, 36, 10, 0, 0, Math.PI * 2); c.fill();
      c.fillRect(73, 50, 10, 100);
      c.beginPath(); c.moveTo(66, 26); c.lineTo(90, 26); c.lineTo(84, 50); c.lineTo(72, 50); c.closePath(); c.fill();
      c.fillRect(126, 56, 12, 46); c.fillRect(122, 52, 20, 8);
      c.beginPath(); c.moveTo(118, 70); c.lineTo(88, 70); c.stroke();
      c.lineWidth = 2.5; c.beginPath(); c.moveTo(132, 102);
      c.bezierCurveTo(140, 140, 120, 160, 100, 152); c.stroke();
    },
    ampoule(c) {
      c.lineWidth = 4;
      c.beginPath(); c.arc(90, 70, 40, Math.PI * 0.78, Math.PI * 2.22); c.lineTo(104, 122); c.lineTo(76, 122); c.closePath(); c.stroke();
      c.beginPath(); for (let i = 0; i < 4; i++) { c.moveTo(74, 128 + i * 7); c.lineTo(106, 128 + i * 7); } c.stroke();
      c.beginPath(); c.moveTo(84, 154); c.lineTo(96, 154); c.stroke();
      c.lineWidth = 2; c.beginPath(); c.moveTo(82, 120); c.lineTo(82, 72);
      for (let i = 0; i < 5; i++) c.lineTo(82 + (i + 1) * 3.2, i % 2 ? 72 : 62);
      c.lineTo(98, 72); c.lineTo(98, 120); c.stroke();
      c.lineWidth = 3; c.beginPath();
      for (let i = 0; i < 7; i++) { const a = Math.PI + i * Math.PI / 6; c.moveTo(90 + Math.cos(a) * 52, 70 + Math.sin(a) * 52); c.lineTo(90 + Math.cos(a) * 66, 70 + Math.sin(a) * 66); }
      c.stroke();
    },
    avion(c) {
      c.lineWidth = 4;
      c.fillRect(20, 62, 140, 9); c.fillRect(20, 102, 140, 9);
      c.beginPath(); for (const x of [34, 62, 118, 146]) { c.moveTo(x, 71); c.lineTo(x, 102); } c.stroke();
      c.lineWidth = 2; c.beginPath(); c.moveTo(34, 71); c.lineTo(62, 102); c.moveTo(146, 71); c.lineTo(118, 102); c.stroke();
      c.lineWidth = 5; c.beginPath(); c.moveTo(90, 40); c.lineTo(90, 160); c.stroke();
      c.fillRect(70, 150, 40, 7);
      c.lineWidth = 4; c.beginPath(); c.moveTo(70, 34); c.lineTo(110, 34); c.stroke();
      c.beginPath(); c.arc(90, 34, 4, 0, Math.PI * 2); c.fill();
    },
    pingouin(c) { drawPenguin(c, 90, 90, 2.6); },
    escape(c) {                                                        // porte verrouillée
      c.lineWidth = 6; c.strokeRect(46, 18, 88, 150);
      c.lineWidth = 3; c.strokeRect(58, 32, 64, 50); c.strokeRect(58, 94, 64, 60);
      c.beginPath(); c.arc(90, 112, 9, 0, Math.PI * 2); c.fill();
      c.beginPath(); c.moveTo(85, 116); c.lineTo(80, 134); c.lineTo(100, 134); c.lineTo(95, 116); c.closePath(); c.fill();
      c.font = 'bold 22px Georgia'; c.textAlign = 'center'; c.textBaseline = 'middle'; c.fillText('? ? ? ?', 90, 57);
    },
    chaussette(c) {
      c.lineWidth = 6; c.beginPath(); c.moveTo(68, 24); c.lineTo(116, 24); c.lineTo(116, 98);
      c.quadraticCurveTo(116, 118, 98, 128); c.lineTo(68, 150); c.quadraticCurveTo(38, 164, 32, 138);
      c.quadraticCurveTo(30, 122, 52, 110); c.lineTo(68, 96); c.closePath(); c.stroke();
      c.lineWidth = 4; c.beginPath(); c.moveTo(68, 44); c.lineTo(116, 44); c.moveTo(68, 58); c.lineTo(116, 58); c.stroke();
    },
    velo(c) {
      c.lineWidth = 5;
      for (const x of [44, 136]) { c.beginPath(); c.arc(x, 118, 34, 0, Math.PI * 2); c.stroke(); }
      c.beginPath(); c.moveTo(44, 118); c.lineTo(74, 70); c.lineTo(122, 70); c.lineTo(90, 118); c.closePath();
      c.moveTo(90, 118); c.lineTo(68, 56); c.moveTo(56, 56); c.lineTo(80, 56);
      c.moveTo(136, 118); c.lineTo(116, 50); c.lineTo(134, 48); c.quadraticCurveTo(146, 58, 134, 68); c.stroke();
    },

    jeux_retro(c) {                                                    // borne d'arcade
      c.lineWidth = 5;
      c.beginPath(); c.moveTo(50, 20); c.lineTo(130, 20); c.lineTo(136, 60); c.lineTo(126, 100); c.lineTo(140, 112);
      c.lineTo(140, 166); c.lineTo(40, 166); c.lineTo(40, 112); c.lineTo(54, 100); c.lineTo(44, 60); c.closePath(); c.stroke();
      c.strokeRect(60, 36, 60, 46);                                    // écran
      c.lineWidth = 3;
      for (const [x, y] of [[72, 48], [80, 48], [88, 48], [96, 56], [104, 64], [76, 70], [84, 70]]) c.fillRect(x, y, 6, 6); // pixels
      c.beginPath(); c.moveTo(48, 112); c.lineTo(132, 112); c.stroke();
      c.beginPath(); c.moveTo(70, 108); c.lineTo(70, 92); c.stroke();  // joystick
      c.beginPath(); c.arc(70, 90, 6, 0, Math.PI * 2); c.fill();
      for (const x of [100, 114]) { c.beginPath(); c.arc(x, 104, 5, 0, Math.PI * 2); c.fill(); }
      c.lineWidth = 2; c.strokeRect(64, 130, 52, 20);
      c.font = 'bold 13px Georgia'; c.textAlign = 'center'; c.textBaseline = 'middle'; c.fillText('1UP', 90, 140);
    },
    voiture_volante(c) {
      c.lineWidth = 4;
      c.beginPath(); c.moveTo(24, 112); c.quadraticCurveTo(30, 92, 56, 90); c.lineTo(72, 70); c.lineTo(116, 70);
      c.lineTo(136, 90); c.quadraticCurveTo(158, 92, 158, 112); c.closePath(); c.stroke();
      c.beginPath(); c.moveTo(80, 76); c.lineTo(80, 90); c.moveTo(78, 90); c.lineTo(132, 90); c.stroke();
      c.beginPath(); c.moveTo(60, 70); c.lineTo(60, 48); c.moveTo(124, 70); c.lineTo(124, 48); c.stroke();
      c.beginPath(); c.ellipse(60, 46, 26, 5, 0, 0, Math.PI * 2); c.stroke();      // rotors
      c.beginPath(); c.ellipse(124, 46, 26, 5, 0, 0, Math.PI * 2); c.stroke();
      c.beginPath(); c.arc(56, 114, 11, 0, Math.PI * 2); c.arc(128, 114, 11, 0, Math.PI * 2); c.fill();
      c.lineWidth = 3; c.setLineDash([10, 8]);
      c.beginPath(); c.moveTo(40, 140); c.lineTo(144, 140); c.moveTo(56, 156); c.lineTo(128, 156); c.stroke();
      c.setLineDash([]);
    },
    fusion(c) {                                                        // tokamak
      c.lineWidth = 6; c.beginPath(); c.ellipse(90, 92, 70, 40, 0, 0, Math.PI * 2); c.stroke();
      c.lineWidth = 4; c.beginPath(); c.ellipse(90, 92, 34, 16, 0, 0, Math.PI * 2); c.stroke();
      c.lineWidth = 2;
      for (let i = 0; i < 12; i++) {
        const a = i * Math.PI / 6;
        c.beginPath(); c.moveTo(90 + Math.cos(a) * 36, 92 + Math.sin(a) * 18); c.lineTo(90 + Math.cos(a) * 68, 92 + Math.sin(a) * 38); c.stroke();
      }
      c.beginPath(); c.arc(90, 92, 7, 0, Math.PI * 2); c.fill();
      c.lineWidth = 3; c.beginPath(); c.moveTo(90, 50); c.lineTo(90, 20); c.moveTo(80, 28); c.lineTo(90, 18); c.lineTo(100, 28); c.stroke();
      c.font = 'bold 16px Georgia'; c.textAlign = 'center'; c.fillText('U', 90, 158);
    },
    tunnel(c) {                                                        // portail en spirale
      c.lineWidth = 3;
      for (let i = 0; i < 6; i++) { c.beginPath(); c.ellipse(90, 90, 70 - i * 11, 76 - i * 12, i * 0.25, 0, Math.PI * 2); c.stroke(); }
      c.lineWidth = 2; c.beginPath();
      for (let t = 0; t < 26; t += 0.2) { const r = 4 + t * 2.4; const x = 90 + Math.cos(t) * r, y = 90 + Math.sin(t) * r; t === 0 ? c.moveTo(x, y) : c.lineTo(x, y); }
      c.stroke();
      c.beginPath(); c.arc(90, 90, 6, 0, Math.PI * 2); c.fill();
    },
    androide(c) {
      c.lineWidth = 4;
      c.beginPath(); c.ellipse(90, 40, 20, 24, 0, 0, Math.PI * 2); c.stroke();      // tête
      c.fillRect(80, 36, 6, 4); c.fillRect(94, 36, 6, 4);
      c.beginPath(); c.moveTo(82, 50); c.lineTo(98, 50); c.stroke();
      c.beginPath(); c.moveTo(90, 64); c.lineTo(90, 72); c.stroke();
      c.beginPath(); c.moveTo(62, 76); c.lineTo(118, 76); c.lineTo(112, 130); c.lineTo(68, 130); c.closePath(); c.stroke(); // torse
      c.lineWidth = 2; c.beginPath(); c.moveTo(76, 90); c.lineTo(104, 90); c.lineTo(100, 124); c.lineTo(80, 124); c.closePath(); c.stroke(); // tablier
      c.lineWidth = 4; c.beginPath();
      c.moveTo(62, 78); c.lineTo(48, 118); c.moveTo(118, 78); c.lineTo(136, 108);
      c.moveTo(80, 130); c.lineTo(76, 168); c.moveTo(100, 130); c.lineTo(104, 168); c.stroke();
      c.beginPath(); c.moveTo(150, 40); c.lineTo(132, 150); c.stroke();             // balai
      c.beginPath(); c.moveTo(118, 150); c.lineTo(146, 150); c.lineTo(140, 170); c.lineTo(122, 170); c.closePath(); c.fill();
    },
    nevergear(c) {                                                     // casque immersif
      c.lineWidth = 5;
      c.beginPath(); c.arc(90, 92, 56, Math.PI * 1.05, Math.PI * 1.95); c.stroke();
      c.beginPath(); c.moveTo(34, 96); c.quadraticCurveTo(90, 70, 146, 96); c.lineTo(146, 122);
      c.quadraticCurveTo(90, 140, 34, 122); c.closePath(); c.stroke();
      c.lineWidth = 2; c.beginPath(); c.moveTo(44, 106); c.quadraticCurveTo(90, 88, 136, 106); c.stroke();
      c.lineWidth = 4; c.beginPath(); c.moveTo(146, 112); c.bezierCurveTo(176, 120, 150, 160, 168, 172); c.stroke();
      c.fillRect(70, 30, 40, 8);
      c.lineWidth = 2;
      for (let i = 0; i < 3; i++) { c.beginPath(); c.arc(90, 26, 10 + i * 8, Math.PI * 1.2, Math.PI * 1.8); c.stroke(); }
    },
    jardin(c) {
      c.lineWidth = 4; c.beginPath(); c.arc(90, 90, 52, 0, Math.PI * 2); c.stroke();
      c.lineWidth = 2; c.beginPath(); c.ellipse(90, 90, 80, 18, -0.3, 0, Math.PI * 2); c.stroke();
      c.lineWidth = 5; c.beginPath(); c.moveTo(90, 124); c.lineTo(90, 88); c.stroke();
      c.beginPath(); c.arc(90, 76, 18, 0, Math.PI * 2); c.arc(76, 88, 12, 0, Math.PI * 2); c.arc(104, 88, 12, 0, Math.PI * 2); c.fill();
      c.lineWidth = 3; c.beginPath(); c.moveTo(56, 124); c.quadraticCurveTo(90, 116, 124, 124); c.stroke();
      c.beginPath(); c.arc(160, 64, 5, 0, Math.PI * 2); c.fill();
    },
    babel(c) {
      c.lineWidth = 5;
      c.beginPath(); c.moveTo(70, 50); c.quadraticCurveTo(40, 52, 42, 90); c.quadraticCurveTo(44, 130, 76, 132); c.stroke();
      c.beginPath(); c.arc(78, 92, 18, 0, Math.PI * 2); c.fill();
      c.lineWidth = 3;
      for (let i = 0; i < 3; i++) { c.beginPath(); c.arc(78, 92, 30 + i * 14, -0.6, 0.6); c.stroke(); }
      c.font = 'bold 24px Georgia'; c.textAlign = 'center'; c.textBaseline = 'middle';
      c.fillText('A', 150, 48); c.fillText('Ω', 154, 136); c.fillText('?!', 138, 92);
    },
    cristal(c) {
      c.lineWidth = 4;
      c.beginPath(); c.moveTo(90, 16); c.lineTo(128, 60); c.lineTo(116, 150); c.lineTo(64, 150); c.lineTo(52, 60); c.closePath(); c.stroke();
      c.lineWidth = 2; c.beginPath();
      c.moveTo(90, 16); c.lineTo(90, 150); c.moveTo(52, 60); c.lineTo(90, 76); c.lineTo(128, 60);
      c.moveTo(64, 150); c.lineTo(90, 76); c.lineTo(116, 150); c.stroke();
      for (const [x, y] of [[40, 30], [146, 36], [34, 120], [150, 110]]) {
        c.beginPath(); c.moveTo(x, y - 8); c.lineTo(x, y + 8); c.moveTo(x - 8, y); c.lineTo(x + 8, y); c.stroke();
      }
      c.fillRect(54, 156, 72, 8);
    },
    holo(c) {
      c.lineWidth = 4;
      c.beginPath(); c.ellipse(90, 156, 46, 10, 0, 0, Math.PI * 2); c.fill();
      c.lineWidth = 2; c.setLineDash([6, 5]);
      c.beginPath(); c.moveTo(56, 150); c.lineTo(36, 30); c.moveTo(124, 150); c.lineTo(144, 30); c.stroke();
      c.setLineDash([]);
      c.lineWidth = 4;
      c.beginPath(); c.arc(90, 56, 12, 0, Math.PI * 2); c.stroke();
      c.beginPath(); c.moveTo(90, 68); c.lineTo(90, 108); c.moveTo(70, 80); c.lineTo(90, 86); c.lineTo(112, 72);
      c.moveTo(90, 108); c.lineTo(78, 136); c.moveTo(90, 108); c.lineTo(102, 136); c.stroke();
      c.lineWidth = 1.5;
      for (let y = 40; y < 140; y += 10) { c.beginPath(); c.moveTo(66, y); c.lineTo(114, y); c.stroke(); }
    },
    bottes(c) {
      c.lineWidth = 5;
      c.beginPath(); c.moveTo(66, 24); c.lineTo(104, 24); c.lineTo(104, 92); c.lineTo(148, 108); c.lineTo(150, 124);
      c.lineTo(62, 124); c.closePath(); c.stroke();
      c.fillRect(60, 120, 92, 10);
      c.lineWidth = 2; c.beginPath(); c.moveTo(66, 44); c.lineTo(104, 44); c.moveTo(66, 60); c.lineTo(104, 60); c.stroke();
      c.lineWidth = 3;
      for (let i = 0; i < 3; i++) { c.beginPath(); c.ellipse(106, 146 + i * 11, 42 - i * 8, 4, 0, 0, Math.PI * 2); c.stroke(); }
    },
    nano(c) {
      c.save(); c.translate(90, 90); c.rotate(-0.6);
      c.lineWidth = 5;
      c.beginPath(); c.moveTo(-50, -22); c.lineTo(0, -22); c.lineTo(0, 22); c.lineTo(-50, 22); c.arc(-50, 0, 22, Math.PI / 2, Math.PI * 1.5); c.stroke();
      c.beginPath(); c.moveTo(0, -22); c.lineTo(50, -22); c.arc(50, 0, 22, -Math.PI / 2, Math.PI / 2); c.lineTo(0, 22); c.closePath(); c.fill();
      c.restore();
      c.lineWidth = 2;
      for (const [x, y, r] of [[40, 40, 7], [150, 140, 9], [140, 40, 6], [36, 140, 6]]) {
        c.beginPath(); c.arc(x, y, r, 0, Math.PI * 2); c.stroke();
        c.beginPath(); for (let i = 0; i < 4; i++) { const a = i * Math.PI / 2; c.moveTo(x + Math.cos(a) * r, y + Math.sin(a) * r); c.lineTo(x + Math.cos(a) * (r + 5), y + Math.sin(a) * (r + 5)); } c.stroke();
      }
    }
  };

  /* =====================================================================
   * Textures procédurales (murs, tableaux, parquet, plafond, vitrines)
   * ===================================================================== */
  function makeTex(draw) {
    const c = document.createElement('canvas');
    c.width = c.height = TEX;
    const g = c.getContext('2d');
    draw(g);
    return new Uint32Array(g.getImageData(0, 0, TEX, TEX).data.buffer);
  }

  function wallBase(g, variant) {
    g.fillStyle = variant ? '#641a25' : '#56141f';                 // papier peint bordeaux
    g.fillRect(0, 0, TEX, 90);
    g.fillStyle = 'rgba(255,215,170,0.05)';
    for (let x = 0; x < TEX; x += 16) g.fillRect(x, 0, 8, 90);
    g.fillStyle = 'rgba(212,175,55,0.16)';                          // motif damassé
    for (let y = 16, row = 0; y < 86; y += 18, row++) {
      for (let x = row % 2 ? 16 : 0; x <= TEX; x += 32) {
        g.beginPath(); g.moveTo(x, y - 5); g.lineTo(x + 4, y); g.lineTo(x, y + 5); g.lineTo(x - 4, y); g.closePath(); g.fill();
      }
    }
    let gr = g.createLinearGradient(0, 0, 0, 8);                    // corniche dorée
    gr.addColorStop(0, '#f1d77a'); gr.addColorStop(0.5, GOLD); gr.addColorStop(1, '#6b5214');
    g.fillStyle = gr; g.fillRect(0, 0, TEX, 8);
    gr = g.createLinearGradient(0, 86, 0, 92);                      // cimaise
    gr.addColorStop(0, '#f1d77a'); gr.addColorStop(1, '#7a5e18');
    g.fillStyle = gr; g.fillRect(0, 86, TEX, 6);
    g.fillStyle = '#3b2414'; g.fillRect(0, 92, TEX, 30);            // lambris en bois sombre
    for (const px of [5, 47, 89]) {
      g.strokeStyle = '#5c3b22'; g.lineWidth = 2; g.strokeRect(px + 1, 96, 32, 22);
      g.strokeStyle = '#26160b'; g.lineWidth = 1; g.strokeRect(px + 4, 99, 26, 16);
    }
    g.fillStyle = '#1c1008'; g.fillRect(0, 122, TEX, 6);            // plinthe
  }

  function goldFrame(g, x, y, w, h, t) {
    const gr = g.createLinearGradient(x, y, x + w, y + h);
    gr.addColorStop(0, '#f6e08f'); gr.addColorStop(0.45, GOLD); gr.addColorStop(1, '#5e4610');
    g.fillStyle = gr; g.fillRect(x, y, w, h);
    g.strokeStyle = '#3d2c08'; g.lineWidth = 1;
    g.strokeRect(x + 0.5, y + 0.5, w - 1, h - 1);
    g.strokeRect(x + t - 0.5, y + t - 0.5, w - 2 * t + 1, h - 2 * t + 1);
  }

  const ARTS = [
    (g, x, y, w, h, R) => {                                          // paysage
      const s = g.createLinearGradient(0, y, 0, y + h); s.addColorStop(0, '#7fb2d9'); s.addColorStop(1, '#f2d9a6');
      g.fillStyle = s; g.fillRect(x, y, w, h);
      g.fillStyle = '#f6d36b'; g.beginPath(); g.arc(x + w * (0.2 + R() * 0.6), y + h * 0.3, 5, 0, 7); g.fill();
      g.fillStyle = '#5f7f3a'; g.beginPath(); g.moveTo(x, y + h);
      for (let i = 0; i <= 6; i++) g.lineTo(x + i * w / 6, y + h * (0.55 + R() * 0.2));
      g.lineTo(x + w, y + h); g.fill();
      g.fillStyle = '#3e5a26'; g.fillRect(x, y + h * 0.82, w, h * 0.18);
    },
    (g, x, y, w, h, R) => {                                          // marine
      g.fillStyle = '#a9c7da'; g.fillRect(x, y, w, h * 0.5);
      g.fillStyle = '#2f5d7c'; g.fillRect(x, y + h * 0.5, w, h * 0.5);
      g.strokeStyle = 'rgba(255,255,255,.7)'; g.lineWidth = 1;
      for (let i = 0; i < 6; i++) { const yy = y + h * (0.58 + i * 0.07); g.beginPath(); g.moveTo(x + R() * 10, yy); g.lineTo(x + w - R() * 10, yy); g.stroke(); }
      g.fillStyle = '#5a3a1e'; const bx = x + w * (0.3 + R() * 0.3); g.fillRect(bx, y + h * 0.48, 14, 4);
      g.fillStyle = '#f4ecd8'; g.beginPath(); g.moveTo(bx + 7, y + h * 0.2); g.lineTo(bx + 7, y + h * 0.47); g.lineTo(bx + 15, y + h * 0.47); g.fill();
    },
    (g, x, y, w, h) => {                                             // portrait
      g.fillStyle = '#2b1d14'; g.fillRect(x, y, w, h);
      g.fillStyle = '#151515'; g.beginPath(); g.ellipse(x + w / 2, y + h + 4, w * 0.36, h * 0.38, 0, 0, 7); g.fill();
      g.fillStyle = '#e2b998'; g.beginPath(); g.ellipse(x + w / 2, y + h * 0.42, 8, 11, 0, 0, 7); g.fill();
      g.fillStyle = '#4a2e1a'; g.beginPath(); g.ellipse(x + w / 2, y + h * 0.3, 10, 7, 0, Math.PI, 0); g.fill();
      g.fillStyle = '#f4ecd8'; g.fillRect(x + w / 2 - 6, y + h * 0.66, 12, 3);
    },
    (g, x, y, w, h, R) => {                                          // abstrait géométrique
      g.fillStyle = '#efe6d2'; g.fillRect(x, y, w, h);
      const cols = ['#c0392b', '#2c5aa0', '#e8b923', '#efe6d2', '#efe6d2'];
      for (let i = 0; i < 5; i++) { g.fillStyle = cols[i]; g.fillRect(x + R() * w * 0.7, y + R() * h * 0.7, 8 + R() * 18, 8 + R() * 14); }
      g.fillStyle = '#111';
      for (let i = 0; i < 3; i++) { g.fillRect(x + R() * w, y, 2, h); g.fillRect(x, y + R() * h, w, 2); }
    },
    (g, x, y, w, h, R) => {                                          // ciel étoilé
      g.fillStyle = '#1c2a4f'; g.fillRect(x, y, w, h);
      g.strokeStyle = 'rgba(120,160,220,.6)'; g.lineWidth = 2;
      for (let i = 0; i < 4; i++) { g.beginPath(); g.arc(x + R() * w, y + R() * h * 0.6, 6 + R() * 8, 0, 4); g.stroke(); }
      g.fillStyle = '#f2d64b';
      for (let i = 0; i < 9; i++) { g.beginPath(); g.arc(x + R() * w, y + R() * h * 0.7, 1.5 + R() * 2, 0, 7); g.fill(); }
      g.fillStyle = '#0e1426'; g.fillRect(x, y + h * 0.82, w, h * 0.18);
    },
    (g, x, y, w, h, R) => {                                          // nature morte
      g.fillStyle = '#3d2b1d'; g.fillRect(x, y, w, h);
      g.fillStyle = '#6b4a2e'; g.fillRect(x, y + h * 0.7, w, h * 0.3);
      g.fillStyle = '#8aa1b1'; g.beginPath(); g.ellipse(x + w * 0.35, y + h * 0.5, 7, 12, 0, 0, 7); g.fill();
      const fr = ['#c0392b', '#e67e22', '#d4c03a', '#7a2a5a'];
      for (let i = 0; i < 4; i++) { g.fillStyle = fr[i]; g.beginPath(); g.arc(x + w * (0.55 + i * 0.09), y + h * 0.66 - (i % 2) * 4, 4 + R() * 2, 0, 7); g.fill(); }
    }
  ];

  const wallTex = [makeTex(g => wallBase(g, 0)), makeTex(g => wallBase(g, 1))];
  const paintTex = [];
  for (let i = 0; i < 12; i++) {
    paintTex.push(makeTex(g => {
      wallBase(g, i % 2);
      const R = mulberry32(1000 + i * 77 + Math.floor(Math.random() * 1e6));
      const glow = g.createRadialGradient(64, 10, 2, 64, 40, 60);    // halo du spot
      glow.addColorStop(0, 'rgba(255,230,180,.35)'); glow.addColorStop(1, 'rgba(255,230,180,0)');
      g.fillStyle = glow; g.fillRect(0, 8, TEX, 78);
      goldFrame(g, 30, 16, 68, 56, 6);
      ARTS[i % ARTS.length](g, 36, 22, 56, 44, R);
      g.fillStyle = '#b89640'; g.fillRect(56, 76, 16, 5);              // plaque en laiton
      g.fillStyle = '#5e4610'; g.fillRect(58, 78, 12, 1);
    }));
  }

  const floorTex = makeTex(g => {                                    // parquet
    const R = mulberry32(7), ph = 16;
    for (let row = 0; row < TEX / ph; row++) {
      let x = -Math.floor(R() * 48);
      while (x < TEX) {
        const len = 44 + Math.floor(R() * 40), t = R();
        g.fillStyle = `rgb(${130 + t * 40 | 0},${78 + t * 28 | 0},${38 + t * 18 | 0})`;
        g.fillRect(x, row * ph, len, ph);
        g.strokeStyle = 'rgba(70,35,12,.25)'; g.lineWidth = 1;
        for (let k = 0; k < 3; k++) { const yy = row * ph + 3 + k * 4 + R() * 2; g.beginPath(); g.moveTo(x, yy); g.lineTo(x + len, yy + R() * 2 - 1); g.stroke(); }
        g.fillStyle = '#3a1f0c'; g.fillRect(x, row * ph, 1, ph);
        x += len;
      }
      g.fillStyle = '#3a1f0c'; g.fillRect(0, row * ph, TEX, 1);
    }
  });

  const ceilTex = makeTex(g => {                                     // plafond à caissons + lustre
    g.fillStyle = '#cdbd9a'; g.fillRect(0, 0, TEX, TEX);
    g.fillStyle = '#a8966f'; g.fillRect(10, 10, 108, 108);
    g.fillStyle = '#d9cba9'; g.fillRect(16, 16, 96, 96);
    const lamp = g.createRadialGradient(64, 64, 2, 64, 64, 30);
    lamp.addColorStop(0, '#fffbe8'); lamp.addColorStop(0.35, '#f6e2a6'); lamp.addColorStop(1, 'rgba(217,203,169,0)');
    g.fillStyle = lamp; g.fillRect(30, 30, 68, 68);
    g.strokeStyle = GOLD; g.lineWidth = 2; g.beginPath(); g.arc(64, 64, 12, 0, 7); g.stroke();
  });

  const relicTex = {};
  for (const r of [...normales, ...boutiques]) {
    relicTex[r.id] = makeTex(g => {
      g.fillStyle = 'rgb(25,14,8)';                                    // ombre au sol
      g.beginPath(); g.ellipse(64, 124, 38, 4, 0, 0, 7); g.fill();
      let gr = g.createLinearGradient(36, 0, 92, 0);                   // colonne en marbre
      gr.addColorStop(0, '#9b958c'); gr.addColorStop(0.4, '#f1ede6'); gr.addColorStop(1, '#8a847b');
      g.fillStyle = gr; g.fillRect(40, 72, 48, 46);
      g.strokeStyle = 'rgba(110,105,100,.5)'; g.lineWidth = 1;
      g.beginPath(); g.moveTo(48, 76); g.bezierCurveTo(60, 90, 50, 100, 66, 116); g.moveTo(74, 74); g.bezierCurveTo(80, 92, 70, 104, 82, 114); g.stroke();
      goldFrame(g, 32, 114, 64, 9, 2);                                 // socle
      goldFrame(g, 34, 66, 60, 8, 2);                                  // chapiteau
      const retro = r.id === 'jeux_retro', futur = r.epoque === 'futur';
      g.fillStyle = '#2a1608'; g.fillRect(30, 6, 68, 60);              // vitrine
      gr = g.createLinearGradient(0, 10, 0, 62);
      if (retro) { gr.addColorStop(0, '#1a0638'); gr.addColorStop(1, '#05010f'); }       // fond « salle d'arcade »
      else if (futur) { gr.addColorStop(0, '#123a5c'); gr.addColorStop(1, '#061426'); }  // fond bleu nuit
      else if (r.produit) { gr.addColorStop(0, '#1f6f5c'); gr.addColorStop(1, '#0b3028'); } // fond vert « boutique »
      else { gr.addColorStop(0, '#8e1d2b'); gr.addColorStop(1, '#4a0c15'); }             // fond velours
      g.fillStyle = gr; g.fillRect(33, 9, 62, 54);
      if (futur) {
        g.strokeStyle = 'rgba(110,220,255,.18)'; g.lineWidth = 1;
        for (let y = 12; y < 62; y += 5) { g.beginPath(); g.moveTo(33, y); g.lineTo(95, y); g.stroke(); }
      }
      let ink = '#f0cf62';
      if (retro) {
        ink = g.createLinearGradient(39, 11, 89, 61);
        ['#ff2bd6', '#ffe14d', '#3dff8a', '#2bd9ff', '#9b5bff'].forEach((c, i) => ink.addColorStop(i / 4, c));
        for (let i = 0; i < 14; i++) { g.fillStyle = ['#ff2bd6', '#ffe14d', '#2bd9ff'][i % 3]; g.fillRect(34 + (i * 37) % 58, 10 + (i * 23) % 50, 2, 2); }
      } else if (futur) ink = '#7fe6ff';
      g.save(); g.translate(39, 11); g.scale(50 / 180, 50 / 180);
      g.fillStyle = ink; g.strokeStyle = ink; g.lineCap = 'round'; g.lineJoin = 'round';
      ICONS[r.icone || r.id](g);
      g.restore();
      g.fillStyle = 'rgba(255,255,255,.55)';                           // reflets du verre
      g.beginPath(); g.moveTo(36, 50); g.lineTo(52, 12); g.lineTo(56, 12); g.lineTo(40, 50); g.fill();
      g.beginPath(); g.moveTo(44, 58); g.lineTo(64, 12); g.lineTo(66, 12); g.lineTo(46, 58); g.fill();
      if (retro) {                                                     // cadre néon arc-en-ciel
        const n = g.createLinearGradient(30, 6, 98, 66);
        ['#ff2bd6', '#ffe14d', '#3dff8a', '#2bd9ff'].forEach((c, i) => n.addColorStop(i / 3, c));
        g.strokeStyle = n; g.lineWidth = 4; g.strokeRect(31, 7, 66, 58);
      } else {
        g.strokeStyle = futur ? '#cfd8e0' : GOLD; g.lineWidth = 2; g.strokeRect(31, 7, 66, 58);
      }
    });
  }
  const rocher = g => {
    g.fillStyle = '#5c5650'; g.beginPath(); g.ellipse(64, 112, 34, 14, 0, 0, 7); g.fill();
    g.fillStyle = '#76706a'; g.beginPath(); g.ellipse(60, 106, 26, 9, 0, 0, 7); g.fill();
  };
  const secretTex = {
    pingouin: makeTex(g => { rocher(g); drawPenguin(g, 64, 70, 1.9); }),   // petite figurine discrète
    escape: makeTex(g => {                                                // minuscule coffret verrouillé
      rocher(g);
      g.fillStyle = '#5a3418'; g.fillRect(36, 70, 56, 34);
      g.fillStyle = '#7a4a24'; g.beginPath(); g.moveTo(36, 72); g.quadraticCurveTo(64, 46, 92, 72); g.closePath(); g.fill();
      g.fillStyle = '#b8902f'; g.fillRect(36, 70, 56, 4); g.fillRect(46, 58, 4, 46); g.fillRect(78, 58, 4, 46);
      g.fillRect(58, 78, 12, 12); g.fillStyle = '#1c1008'; g.fillRect(62, 81, 4, 6);
    })
  };

  /* =====================================================================
   * Moteur de raycasting
   * ===================================================================== */
  const buf = document.createElement('canvas');
  buf.width = RW; buf.height = RH;
  const bctx = buf.getContext('2d');
  const img = bctx.createImageData(RW, RH);
  const pix = new Uint32Array(img.data.buffer);
  const zbuf = new Float32Array(RW);
  const FOG_R = 16, FOG_G = 9, FOG_B = 7;
  let retroGlow = null;   // position à l'écran de la borne « Jeux rétros » (pour son halo lumineux)

  function shade(c, f) {
    const k = f > 1 ? 0 : 1 - f;
    let r = (c & 255) * f + FOG_R * k, g = ((c >>> 8) & 255) * f + FOG_G * k, b = ((c >>> 16) & 255) * f + FOG_B * k;
    if (r > 255) r = 255; if (g > 255) g = 255; if (b > 255) b = 255;
    return 0xff000000 | (b << 16) | (g << 8) | r;
  }
  const light = d => Math.min(1.15, 1.35 / (1 + d * 0.32));

  function wallTexFor(x, y, f) {
    let h = Math.imul(x + 11, 73856093) ^ Math.imul(y + 7, 19349663) ^ Math.imul(f + 3, 83492791);
    h = (h ^ (h >>> 13)) >>> 0;
    return (h % 10) < 6 ? wallTex[h & 1] : paintTex[(h >>> 5) % paintTex.length];
  }

  function render3D() {
    const dirX = Math.cos(pl.a), dirY = Math.sin(pl.a);
    const plX = -dirY * 0.66, plY = dirX * 0.66;
    const h2 = RH / 2;

    // Sol (parquet) et plafond (caissons)
    const rx0 = dirX - plX, ry0 = dirY - plY, rx1 = dirX + plX, ry1 = dirY + plY;
    for (let y = h2; y < RH; y++) {
      const p = y - h2 + 0.5;
      const rowD = h2 / p;
      const sx = rowD * (rx1 - rx0) / RW, sy = rowD * (ry1 - ry0) / RW;
      let fx = pl.x + rowD * rx0, fy = pl.y + rowD * ry0;
      const base = light(rowD);
      const fo = y * RW, co = (RH - y - 1) * RW;
      for (let x = 0; x < RW; x++) {
        const cx = Math.floor(fx), cy = Math.floor(fy);
        const ux = fx - cx, uy = fy - cy;
        const ti = (((uy * TEX) | 0) & (TEX - 1)) * TEX + (((ux * TEX) | 0) & (TEX - 1));
        const dx = ux - 0.5, dy = uy - 0.5;
        const pool = 1 + 0.6 * Math.max(0, 1 - (dx * dx + dy * dy) * 5);   // flaque de lumière sous chaque lustre
        pix[fo + x] = shade(floorTex[ti], base * pool);
        pix[co + x] = shade(ceilTex[ti], base * 1.05);
        fx += sx; fy += sy;
      }
    }

    // Murs (DDA)
    for (let x = 0; x < RW; x++) {
      const cam = 2 * x / RW - 1;
      const rdx = dirX + plX * cam, rdy = dirY + plY * cam;
      let mx = Math.floor(pl.x), my = Math.floor(pl.y);
      const ddx = Math.abs(1 / rdx), ddy = Math.abs(1 / rdy);
      let stepX, stepY, sdx, sdy, side = 0;
      if (rdx < 0) { stepX = -1; sdx = (pl.x - mx) * ddx; } else { stepX = 1; sdx = (mx + 1 - pl.x) * ddx; }
      if (rdy < 0) { stepY = -1; sdy = (pl.y - my) * ddy; } else { stepY = 1; sdy = (my + 1 - pl.y) * ddy; }
      for (let i = 0; i < 256; i++) {
        if (sdx < sdy) { sdx += ddx; mx += stepX; side = 0; } else { sdy += ddy; my += stepY; side = 1; }
        if (wallAt(mx, my)) break;
      }
      const perp = Math.max(0.0001, side === 0 ? sdx - ddx : sdy - ddy);
      zbuf[x] = perp;
      const lineH = RH / perp;
      const ds = Math.max(0, Math.floor(h2 - lineH / 2)), de = Math.min(RH - 1, Math.floor(h2 + lineH / 2));
      let wx = side === 0 ? pl.y + perp * rdy : pl.x + perp * rdx;
      wx -= Math.floor(wx);
      let tx = (wx * TEX) | 0;
      if ((side === 0 && rdx > 0) || (side === 1 && rdy < 0)) tx = TEX - tx - 1;
      const face = side === 0 ? (stepX > 0 ? 0 : 1) : (stepY > 0 ? 2 : 3);
      const tex = wallTexFor(mx, my, face);
      const f = light(perp) * (side ? 0.8 : 1);
      const step = TEX / lineH;
      let tp = (ds - h2 + lineH / 2) * step;
      for (let y = ds; y <= de; y++) {
        let ty = tp | 0; if (ty > TEX - 1) ty = TEX - 1;
        tp += step;
        pix[y * RW + x] = shade(tex[ty * TEX + tx], f);
      }
    }

    // Vitrines et figurine (sprites triés du plus loin au plus proche)
    retroGlow = null;
    const inv = 1 / (plX * dirY - dirX * plY);
    const list = relics.filter(r => !r.taken)
      .map(r => ({ r, d: (r.tx - pl.x) ** 2 + (r.ty - pl.y) ** 2 }))
      .sort((a, b) => b.d - a.d);
    for (const { r } of list) {
      const sx = r.tx - pl.x, sy = r.ty - pl.y;
      const tX = inv * (dirY * sx - dirX * sy);
      const tY = inv * (-plY * sx + plX * sy);
      if (tY <= 0.15) continue;
      const screenX = (RW / 2) * (1 + tX / tY);
      const full = RH / tY;
      const size = full * (r.secret ? 0.3 : 0.86);
      const bottom = h2 + full / 2, top = bottom - size, left = screenX - size / 2;
      const x0 = Math.max(0, Math.floor(left)), x1 = Math.min(RW - 1, Math.floor(left + size));
      const y0 = Math.max(0, Math.floor(top)), y1 = Math.min(RH - 1, Math.floor(bottom));
      const tex = r.secret ? secretTex[r.id] : relicTex[r.id];
      const glowing = r.id === 'jeux_retro';
      const f = glowing ? 1.08 + 0.12 * Math.sin(performance.now() / 260) : light(tY) * 1.05;
      if (glowing) {
        const col = Math.min(RW - 1, Math.max(0, Math.round(screenX)));
        retroGlow = { x: screenX, y: top + size * 0.3, size, visible: screenX > -size && screenX < RW + size && tY < zbuf[col] + 0.5 };
      }
      for (let x = x0; x <= x1; x++) {
        if (tY >= zbuf[x]) continue;
        const tx = ((x - left) * TEX / size) | 0;
        if (tx < 0 || tx >= TEX) continue;
        for (let y = y0; y <= y1; y++) {
          const ty = ((y - top) * TEX / size) | 0;
          if (ty < 0 || ty >= TEX) continue;
          const c = tex[ty * TEX + tx];
          if ((c >>> 24) < 128) continue;
          pix[y * RW + x] = shade(c, f);
        }
      }
    }
    bctx.putImageData(img, 0, 0);
  }

  /* =====================================================================
   * Interface : cartels, mini-carte centrée sur le personnage, messages
   * ===================================================================== */
  let toast = { text: '', until: 0 };
  const showToast = (text, s = 3.5) => { toast = { text, until: performance.now() + s * 1000 }; };

  function panel(x, y, w, h) {
    ctx.fillStyle = 'rgba(20,10,8,.82)'; ctx.fillRect(x, y, w, h);
    ctx.strokeStyle = GOLD; ctx.lineWidth = 2; ctx.strokeRect(x + 1, y + 1, w - 2, h - 2);
    ctx.strokeStyle = 'rgba(212,175,55,.35)'; ctx.lineWidth = 1; ctx.strokeRect(x + 5.5, y + 5.5, w - 11, h - 11);
  }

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

  function etoile(c, x, y, r, col) {
    c.save(); c.fillStyle = col; c.strokeStyle = '#1a0b24'; c.lineWidth = 1.5;
    c.beginPath();
    for (let i = 0; i < 10; i++) {
      const a = -Math.PI / 2 + i * Math.PI / 5, rr = i % 2 ? r * 0.45 : r;
      c.lineTo(x + Math.cos(a) * rr, y + Math.sin(a) * rr);
    }
    c.closePath(); c.fill(); c.stroke(); c.restore();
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
    for (const r of secretes) {                                        // reliques secrètes (aide au joueur)
      if (!r.taken) etoile(ctx, cx + (r.tx - pl.x) * S, cy + (r.ty - pl.y) * S, 7 + Math.sin(performance.now() / 180), '#c77dff');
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
    ctx.fillText(`${vues} / ${normales.length}   ` + '★'.repeat(nbSecrets()), 32, 44);

    drawMinimap();

    const r = relicInFront();
    if (r) {
      const txt = r.secret ? (r.jeu === 'escape' ? 'Entrée — Un minuscule coffret verrouillé…' : 'Entrée — Une minuscule figurine… étrange.') : r.produit ? `Entrée — Boutique : ${r.nom}` : `Entrée — Observer : ${r.nom}`;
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
    counter.textContent = `Reliques observées : ${vues} / ${normales.length}  ·  ★ Reliques secrètes : ${nbSecrets()} / ${secretes.length}`;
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
  let depuisAccueil = false;   // jeu secret lancé depuis l'écran d'accueil (mode libre)
  let mode = 'start';  // start | maze | fiche | platform | escape | carte | victoire | boutique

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
      'Parcourez les galeries, retrouvez les 20 vitrines d’inventions du passé et du futur… et peut-être des reliques que personne n’a jamais exposées.');
    const b = goldButton(overlay, 'START', true);
    b.addEventListener('click', startGame);
    mk('div', { fontSize: '13px', color: '#b8a582', marginTop: '14px' }, overlay, '(ou appuyez sur Entrée)');

    // Accès direct aux deux jeux secrets, en mode libre (ne valide pas les reliques du musée)
    mk('div', { fontSize: '12px', letterSpacing: '4px', color: '#c9b48a', textTransform: 'uppercase', margin: '26px 0 10px' }, overlay, 'Ou jouez directement');
    const jeux = mk('div', { display: 'flex', gap: '14px', flexWrap: 'wrap', justifyContent: 'center' }, overlay);
    goldButton(jeux, '🐧 Le Pingouin Sauteur').addEventListener('click', e => {
      e.currentTarget.blur(); depuisAccueil = true; startPlatform();
    });
    goldButton(jeux, '🔐 La Salle Close (énigmes)').addEventListener('click', e => {
      e.currentTarget.blur(); depuisAccueil = true; startEscape(secretes.find(r => r.jeu === 'escape'));
    });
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
  const boutonCarte = goldButton(bar, '🗺 Carte (E)');
  boutonCarte.addEventListener('click', () => {
    boutonCarte.blur();
    if (mode === 'maze') ouvrirCarte(); else if (mode === 'carte') fermerCarte();
    else if (mode === 'start') showToast('Cliquez d\u2019abord sur START.');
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
      background: r.secret ? (r.jeu === 'escape' ? '#2a1a10' : '#e9f3fb') : retro ? '#0b0220' : futur ? '#0a2238' : '#5a121d',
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
    if (r.secret && lancerJeu) { r.jeu === 'escape' ? startEscape(r) : startPlatform(); return; }
    css(overlay, { display: 'none' }); overlay.replaceChildren();
    mode = 'maze';
    if (!r.secret) {
      r.taken = true;
      updateCounter();
      if (normales.every(n => n.taken)) { showVictoire(); return; }
      showToast(`« ${r.nom} » ajoutée à votre carnet de visite.`);
    }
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
    finSecret(secretes.find(r => r.jeu === 'pingouin'), reussi);
  }

  // Retour au musée après un jeu secret (réussi ou abandonné)
  function finSecret(r, reussi) {
    keys.clear();
    if (depuisAccueil) {                               // mode libre : rien n'est validé, retour à l'accueil
      depuisAccueil = false;
      mode = 'start';
      showStart();
      return;
    }
    css(overlay, { display: 'none' }); overlay.replaceChildren();
    mode = 'maze';
    if (reussi) {
      r.taken = true;
      updateCounter();
      if (normales.every(n => n.taken)) { showVictoire(); return; }
      showToast('★ Relique secrète découverte !', 5);
    }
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
      c.fillText(depuisAccueil ? 'Bien joué ! Entrée : retourner à l\u2019accueil' : 'Relique secrète découverte. Entrée : retourner au musée', DW / 2, DH / 2 + 16);
    }
  }

  /* =====================================================================
   * Carte globale du musée (touche E)
   * ===================================================================== */
  function ouvrirCarte() { mode = 'carte'; keys.clear(); }
  function fermerCarte() { mode = 'maze'; keys.clear(); }

  function drawCarte() {
    const t = performance.now();
    const fond = ctx.createRadialGradient(DW / 2, DH / 2, 80, DW / 2, DH / 2, DW * 0.7);
    fond.addColorStop(0, '#f3e7c9'); fond.addColorStop(1, '#d2bd8f');
    ctx.fillStyle = fond; ctx.fillRect(0, 0, DW, DH);
    ctx.strokeStyle = GOLD_D; ctx.lineWidth = 3; ctx.strokeRect(12, 12, DW - 24, DH - 24);
    ctx.strokeStyle = 'rgba(143,111,28,.5)'; ctx.lineWidth = 1; ctx.strokeRect(19.5, 19.5, DW - 39, DH - 39);

    ctx.fillStyle = INK; ctx.textAlign = 'center'; ctx.textBaseline = 'top';
    ctx.font = '26px Georgia'; ctx.fillText('Plan du Musée des Inventions', DW / 2, 26);
    ctx.font = 'italic 13px Georgia'; ctx.fillStyle = '#6b5a44';
    ctx.fillText('E ou Échap : reprendre la visite', DW / 2, 58);

    // Labyrinthe complet, mis à l'échelle
    const top = 84, S = Math.min((DW - 80) / MW, (DH - top - 70) / MH);
    const ox = (DW - MW * S) / 2, oy = top;
    ctx.fillStyle = '#efe2c2'; ctx.fillRect(ox, oy, MW * S, MH * S);
    ctx.fillStyle = '#5a1420';
    for (let ty = 0; ty < MH; ty++) {
      for (let tx = 0; tx < MW; tx++) {
        if (map[ty * MW + tx]) ctx.fillRect(Math.floor(ox + tx * S), Math.floor(oy + ty * S), Math.ceil(S) + 1, Math.ceil(S) + 1);
      }
    }
    const P = (r) => [ox + (r.tx) * S, oy + (r.ty) * S];

    for (const r of boutiques) { const [x, y] = P(r); ctx.fillStyle = '#2a9d7a'; ctx.fillRect(x - S * 0.35, y - S * 0.35, S * 0.7, S * 0.7); }
    for (const r of normales) {
      const [x, y] = P(r);
      ctx.beginPath();
      if (r.taken) {
        ctx.fillStyle = 'rgba(120,100,70,.45)'; ctx.arc(x, y, S * 0.28, 0, Math.PI * 2); ctx.fill();
        continue;
      }
      const retro = r.id === 'jeux_retro';
      ctx.fillStyle = retro ? `hsl(${(t / 8) % 360},95%,50%)` : (r.epoque === 'futur' ? '#1f7fb0' : '#b8902f');
      ctx.arc(x, y, S * (retro ? 0.5 + 0.08 * Math.sin(t / 200) : 0.42), 0, Math.PI * 2); ctx.fill();
      ctx.strokeStyle = INK; ctx.lineWidth = 1; ctx.stroke();
    }
    for (const r of secretes) {
      const [x, y] = P(r);
      if (r.taken) { etoile(ctx, x, y, S * 0.5, 'rgba(120,100,70,.5)'); continue; }
      const halo = ctx.createRadialGradient(x, y, 0, x, y, S * 1.6);
      halo.addColorStop(0, `rgba(199,125,255,${0.45 + 0.2 * Math.sin(t / 220)})`); halo.addColorStop(1, 'rgba(199,125,255,0)');
      ctx.fillStyle = halo; ctx.fillRect(x - S * 1.6, y - S * 1.6, S * 3.2, S * 3.2);
      etoile(ctx, x, y, S * (0.7 + 0.08 * Math.sin(t / 180)), '#9b3fe0');
    }
    const px = ox + pl.x * S, py = oy + pl.y * S;              // le joueur
    ctx.fillStyle = `rgba(192,57,43,${0.25 + 0.15 * Math.sin(t / 150)})`;
    ctx.beginPath(); ctx.arc(px, py, S * 1.1, 0, Math.PI * 2); ctx.fill();
    drawStickFigure(ctx, px, py, pl.a, '#c0392b');

    // Légende
    const items = [['joueur', 'Vous'], ['histo', 'Relique historique'], ['futur', 'Relique du futur'], ['retro', 'Jeux rétros'],
                   ['secret', 'Relique secrète'], ['vue', 'Déjà observée']];
    if (boutiques.length) items.push(['boutique', 'Boutique']);
    ctx.font = '13px Georgia'; ctx.textAlign = 'left'; ctx.textBaseline = 'middle';
    let lx = 40;
    const ly = DH - 36;
    for (const [type, label] of items) {
      ctx.beginPath();
      if (type === 'joueur') drawStickFigure(ctx, lx, ly, -Math.PI / 2, '#c0392b');
      else if (type === 'secret') etoile(ctx, lx, ly, 8, '#9b3fe0');
      else if (type === 'boutique') { ctx.fillStyle = '#2a9d7a'; ctx.fillRect(lx - 5, ly - 5, 10, 10); }
      else {
        ctx.fillStyle = { histo: '#b8902f', futur: '#1f7fb0', retro: `hsl(${(t / 8) % 360},95%,50%)`, vue: 'rgba(120,100,70,.45)' }[type];
        ctx.arc(lx, ly, 6, 0, Math.PI * 2); ctx.fill();
      }
      ctx.fillStyle = INK; ctx.fillText(label, lx + 13, ly + 1);
      lx += ctx.measureText(label).width + 44;
    }
    ctx.textAlign = 'right';
    ctx.fillText(`Reliques : ${normales.filter(r => r.taken).length} / ${normales.length}   ★ ${nbSecrets()} / ${secretes.length}`, DW - 40, 40);
  }

  /* =====================================================================
   * Victoire : les 20 reliques sont retrouvées
   * ===================================================================== */
  let boutonVictoire = null;
  function showVictoire() {
    mode = 'victoire'; keys.clear();
    const trouves = nbSecrets(), reste = secretes.length - trouves;
    const score = normales.length + trouves;
    overlay.replaceChildren();
    css(overlay, {
      display: 'flex', flexDirection: 'column', alignItems: 'center', justifyContent: 'center', textAlign: 'center',
      background: 'radial-gradient(ellipse at center, rgba(70,22,30,.94) 0%, rgba(18,8,6,.98) 75%)', padding: '20px', boxSizing: 'border-box'
    });
    mk('div', { fontSize: '13px', letterSpacing: '6px', color: '#c9b48a', textTransform: 'uppercase' }, overlay,
      reste ? 'Visite terminée' : 'Visite parfaite');
    mk('div', { fontSize: 'clamp(28px, 5vw, 48px)', letterSpacing: '4px', color: GOLD, margin: '8px 0', textShadow: '0 3px 0 #000' }, overlay, 'Félicitations !');
    mk('div', { width: '220px', height: '1px', background: GOLD, margin: '6px 0 16px', boxShadow: '0 0 8px rgba(212,175,55,.6)' }, overlay);
    mk('div', { color: '#e8d9b5', fontSize: '16px', marginBottom: '18px' }, overlay,
      `Vous avez retrouvé les ${normales.length} reliques du musée.`);
    mk('div', { fontSize: '15px', letterSpacing: '4px', color: '#c9b48a', textTransform: 'uppercase' }, overlay, 'Score');
    mk('div', { fontSize: '64px', color: GOLD, lineHeight: '1.1', textShadow: '0 0 20px rgba(212,175,55,.4)' }, overlay, String(score));
    mk('div', { color: '#e8d9b5', fontSize: '15px', margin: '6px 0 22px' }, overlay,
      `${normales.length} reliques observées + ${trouves} / ${secretes.length} relique${secretes.length > 1 ? 's' : ''} secrète${secretes.length > 1 ? 's' : ''} ` + '★'.repeat(trouves));
    if (reste) {
      mk('div', { fontStyle: 'italic', color: '#c9b48a', maxWidth: '520px', lineHeight: '1.5', marginBottom: '20px', fontSize: '14px' }, overlay,
        `Il reste ${reste} relique${reste > 1 ? 's' : ''} secrète${reste > 1 ? 's' : ''} à découvrir. Elle${reste > 1 ? 's sont signalées' : ' est signalée'} par une étoile violette sur la mini-carte et sur la carte (touche E).`);
      boutonVictoire = goldButton(overlay, 'REJOUER', true);
      boutonVictoire.addEventListener('click', () => {
        css(overlay, { display: 'none' }); overlay.replaceChildren(); boutonVictoire = null;
        mode = 'maze'; keys.clear();
        showToast('Cherchez les étoiles violettes sur la carte !', 4);
      });
    } else {
      boutonVictoire = goldButton(overlay, 'NOUVELLE PARTIE', true);
      boutonVictoire.addEventListener('click', () => location.reload());
    }
    mk('div', { fontSize: '13px', color: '#b8a582', marginTop: '16px' }, overlay, '(ou appuyez sur Entrée)');
  }

  /* =====================================================================
   * Jeu secret n° 2 : la Salle Close (escape game à énigmes)
   * 4 énigmes (devinette, logique, observation, calcul) donnent chacune
   * un chiffre du code de la porte. Certaines s'enchaînent :
   * devinette → horloge, bibliothèque → clé → coffret.
   * ===================================================================== */
  let esc = null, escCtx = null, escCanvas = null, panneau = null;
  const HOTSPOTS = {
    tableau: { x: 80, y: 92, w: 210, h: 150 },
    horloge: { x: 350, y: 70, w: 120, h: 120 },
    biblio: { x: 330, y: 210, w: 210, h: 190 },
    coffre: { x: 575, y: 385, w: 130, h: 85 },
    tapis: { x: 110, y: 455, w: 360, h: 100 },
    porte: { x: 740, y: 110, w: 170, h: 300 }
  };
  const ROMAINS = ['I', 'II', 'III', 'IV'];
  const VERT = '#3fa34d';
  const AUTRES_COULEURS = ['#2c5aa0', '#8b5a2b', '#4b3b6b', '#a0522d', '#b8902f', '#7a1622', '#5a6270'];
  const rnd = n => Math.floor(Math.random() * n);
  const normaliser = t => t.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '')
    .replace(/[^a-z0-9]+/g, ' ').trim().replace(/^(l|la|le|une|un) /, '');

  function startEscape(r) {
    mode = 'escape'; keys.clear();
    // Paramètres tirés au hasard : chaque partie a des réponses différentes
    const depart = 1 + rnd(4);                                   // suite : x → 2x + 1
    const suite = [depart];
    for (let i = 0; i < 4; i++) suite.push(suite[i] * 2 + 1);
    const nbVerts = 2 + rnd(6);                                  // 2 à 7 livres verts
    const d4 = rnd(10);
    const livres = [];                                           // couleurs des livres, étagère par étagère
    for (let row = 0; row < 3; row++) {
      for (let x = 342, i = 0; x < 518; i++) {
        const w = 12 + ((i * 7 + row * 3) % 9);
        livres.push({ row, x, w, h: 40 - ((i * 5) % 6), c: AUTRES_COULEURS[(i + row * 2) % AUTRES_COULEURS.length] });
        x += w + 3;
      }
    }
    const idx = livres.map((_, i) => i).sort(() => Math.random() - 0.5).slice(0, nbVerts);
    idx.forEach(i => { livres[i].c = VERT; });

    esc = {
      r, suite, livres, nbCalcul: 3 * d4 + 4,
      code: [rnd(10), suite[4] % 10, nbVerts, d4],
      trouve: [false, false, false, false], erreurs: {}, cle: false, tapisSouleve: false,
      msg: 'Enfermé dans le cabinet du conservateur ! Résolvez les énigmes de la pièce pour trouver le code de la porte.',
      gagne: false, survol: null
    };
    overlay.replaceChildren();
    css(overlay, { display: 'block', background: '#000', padding: '0' });
    escCanvas = mk('canvas', { display: 'block', width: '100%', height: '100%', cursor: 'default' }, overlay);
    escCanvas.width = DW; escCanvas.height = DH;
    escCtx = escCanvas.getContext('2d');
    const coord = e => {
      const b = escCanvas.getBoundingClientRect();
      return [(e.clientX - b.left) * DW / b.width, (e.clientY - b.top) * DH / b.height];
    };
    const objetSous = (x, y) => Object.keys(HOTSPOTS).find(k => {
      const h = HOTSPOTS[k]; return x >= h.x && x <= h.x + h.w && y >= h.y && y <= h.y + h.h;
    }) || null;
    escCanvas.addEventListener('mousemove', e => {
      if (!esc || esc.gagne) return;
      const o = objetSous(...coord(e));
      if (o !== esc.survol) { esc.survol = o; css(escCanvas, { cursor: o ? 'pointer' : 'default' }); }
    });
    escCanvas.addEventListener('click', e => {
      if (!esc || esc.gagne) return;
      const o = objetSous(...coord(e));
      if (o) { fermerPanneau(); actionEscape(o); }
    });
  }

  /* ---------- Les 4 énigmes ---------- */
  function enigmes() {
    return {
      devinette: {
        titre: 'Énigme du tableau', type: 'Devinette', num: 0,
        texte: 'Glissé derrière le cadre, un billet jauni :\n« J’ai des aiguilles mais je ne couds pas,\nun cadran mais je ne téléphone pas,\nje marche sans jamais avancer. Qui suis-je ? »',
        indice: 'Indice : je suis accrochée au mur de cette pièce… et je fais tic-tac.',
        verifier: t => /\b(horloge|pendule|montre|horloges)\b/.test(normaliser(t)),
        succes: () => `Le billet se retourne : « ${ROMAINS[0]} = ${esc.code[0]} ». Au même instant, l’horloge ralentit…`
      },
      suite: {
        titre: 'Énigme de l’horloge', type: 'Logique', num: 1,
        texte: `Les aiguilles s’arrêtent. Sur le cadran, des nombres gravés :\n${esc.suite.slice(0, 4).join('  –  ')}  –  ?\nQuel nombre complète la suite ?`,
        indice: 'Indice : avez-vous regardé sous le tapis ?',
        verifier: t => normaliser(t) === String(esc.suite[4]),
        succes: () => `Le cadran s’ouvre : « ${ROMAINS[1]} = dernier chiffre de la réponse » → ${esc.code[1]}.`
      },
      livres: {
        titre: 'Énigme de la bibliothèque', type: 'Observation', num: 2,
        texte: 'Une étiquette en laiton est vissée sur l’étagère :\n« Les livres VERTS gardent la clé.\nCombien sont-ils ? »\n(Fermez ce panneau pour bien observer la bibliothèque.)',
        indice: 'Indice : comptez étagère par étagère, de gauche à droite.',
        verifier: t => normaliser(t) === String(esc.code[2]) || normaliser(t) === ['zero', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept'][esc.code[2]],
        succes: () => { esc.cle = true; return `Un livre vert bascule : une petite clé dorée tombe ! Et sur la tranche : « ${ROMAINS[2]} = ${esc.code[2]} ».`; }
      },
      calcul: {
        titre: 'Énigme du coffret', type: 'Calcul', num: 3,
        texte: `La clé tourne. Sous le couvercle, une inscription :\n« Je suis un nombre à un seul chiffre.\nMultiplié par 3 puis augmenté de 4, je deviens ${esc.nbCalcul}.\nQui suis-je ? »`,
        indice: 'Indice : faites le chemin à l’envers. Retirez 4, puis divisez par 3.',
        verifier: t => normaliser(t) === String(esc.code[3]),
        succes: () => `Au fond du coffret, un dernier papier : « ${ROMAINS[3]} = ${esc.code[3]} ».`
      }
    };
  }

  function actionEscape(o) {
    const E = enigmes(), s = esc;
    if (o === 'tableau') {
      if (!s.trouve[0]) ouvrirEnigme(E.devinette);
      else s.msg = 'Le tableau penche légèrement. Le billet a déjà livré son secret.';
    } else if (o === 'horloge') {
      if (!s.trouve[0]) s.msg = 'Les aiguilles tournent bien trop vite pour lire quoi que ce soit… Un autre mystère doit d’abord être percé.';
      else if (!s.trouve[1]) ouvrirEnigme(E.suite);
      else s.msg = 'L’horloge s’est figée. Tic… tac… plus rien.';
    } else if (o === 'biblio') {
      if (!s.cle) ouvrirEnigme(E.livres);
      else s.msg = 'Des traités d’horlogerie, de mécanique, d’optique… Rien d’autre ici.';
    } else if (o === 'coffre') {
      if (!s.cle) s.msg = 'Un coffret solidement verrouillé. Il faudrait une clé…';
      else if (!s.trouve[3]) ouvrirEnigme(E.calcul);
      else s.msg = 'Le coffret est vide à présent.';
    } else if (o === 'tapis') {
      s.tapisSouleve = true;
      s.msg = 'Sous le tapis, quelqu’un a griffonné : « Chaque nombre est le double du précédent, plus un. »';
    } else if (o === 'porte') {
      ouvrirClavier();
    }
  }

  /* ---------- Panneaux (énigme ou serrure) ---------- */
  function cadrePanneau(centre) {
    fermerPanneau();
    panneau = mk('div', Object.assign({
      position: 'absolute', padding: '18px 22px', width: '380px', boxSizing: 'border-box',
      background: 'linear-gradient(#f7f0de, #e6d8b8)', color: INK, textAlign: 'left',
      boxShadow: `0 0 0 3px ${INK}, 0 0 0 6px ${GOLD}, 0 20px 40px rgba(0,0,0,.7)`
    }, centre ? { left: '50%', top: '50%', transform: 'translate(-50%, -50%)', width: 'auto', textAlign: 'center',
                  background: 'linear-gradient(#3b2414, #1c1008)', color: CREAM }
              : { right: '3%', top: '15%' }), overlay);
    return panneau;
  }
  function fermerPanneau() { if (panneau) { panneau.remove(); panneau = null; } }

  function ouvrirEnigme(en) {
    const p = cadrePanneau(false);
    mk('div', { fontSize: '11px', letterSpacing: '3px', textTransform: 'uppercase', color: '#7a5e18' }, p, `${en.type} · chiffre ${ROMAINS[en.num]}`);
    mk('div', { fontSize: '21px', margin: '4px 0 10px' }, p, en.titre);
    mk('div', { fontSize: '15px', lineHeight: '1.5', whiteSpace: 'pre-line', marginBottom: '12px' }, p, en.texte);
    const ligne = mk('div', { display: 'flex', gap: '8px' }, p);
    const champ = mk('input', {
      flex: '1', font: 'inherit', fontSize: '16px', padding: '8px 10px', border: `2px solid ${GOLD_D}`, background: '#fffaf0', color: INK
    }, ligne);
    champ.placeholder = 'Votre réponse…';
    champ.autocomplete = 'off';
    const ok = mk('button', {
      font: 'inherit', fontSize: '15px', padding: '8px 14px', cursor: 'pointer', color: INK,
      background: 'linear-gradient(#f6e08f, #b8902f)', border: `1px solid ${INK}`
    }, ligne, 'Valider');
    const retour = mk('div', { fontSize: '14px', minHeight: '20px', marginTop: '8px', color: '#8e1d2b' }, p, '');
    const aide = mk('div', { fontSize: '14px', fontStyle: 'italic', color: '#5e4610', marginTop: '4px' }, p,
      (esc.erreurs[en.num] || 0) >= 2 ? en.indice : '');
    mk('div', { fontSize: '12px', color: '#6b5a44', marginTop: '10px' }, p, 'Entrée : valider · Échap : fermer le panneau');
    const valider = () => {
      if (!champ.value.trim()) { retour.textContent = 'Écrivez une réponse.'; return; }
      if (en.verifier(champ.value)) {
        esc.trouve[en.num] = true;
        esc.msg = en.succes();
        fermerPanneau();
      } else {
        esc.erreurs[en.num] = (esc.erreurs[en.num] || 0) + 1;
        retour.textContent = 'Ce n’est pas la bonne réponse…';
        if (esc.erreurs[en.num] >= 2) aide.textContent = en.indice;
        champ.select();
      }
    };
    ok.addEventListener('click', valider);
    p.valider = valider;
    setTimeout(() => champ.focus(), 0);
  }

  function ouvrirClavier() {
    let saisie = '';
    const p = cadrePanneau(true);
    mk('div', { fontSize: '13px', letterSpacing: '3px', color: '#c9b48a', textTransform: 'uppercase', marginBottom: '10px' }, p, 'Serrure à code');
    const ecran = mk('div', {
      fontFamily: '"Courier New", monospace', fontSize: '34px', letterSpacing: '10px', padding: '8px 14px', marginBottom: '6px',
      background: '#0d1a12', color: '#7dffa8', border: `2px solid ${GOLD_D}`, minWidth: '170px'
    }, p);
    const info = mk('div', { fontSize: '13px', minHeight: '18px', marginBottom: '10px', color: '#e8d9b5' }, p, '');
    const grille = mk('div', { display: 'grid', gridTemplateColumns: 'repeat(3, 56px)', gap: '8px', justifyContent: 'center' }, p);
    const maj = () => { ecran.textContent = (saisie + '____').slice(0, 4); };
    const tape = ch => {
      if (ch === '←') saisie = saisie.slice(0, -1);
      else if (ch === 'OK') { valider(); return; }
      else if (saisie.length < 4) saisie += ch;
      info.textContent = ''; maj();
    };
    const valider = () => {
      if (saisie.length < 4) { info.textContent = 'Il faut 4 chiffres.'; return; }
      if (saisie === esc.code.join('')) { fermerPanneau(); esc.gagne = true; esc.msg = ''; drawEscape(); }
      else { info.textContent = 'Code incorrect… la serrure résiste.'; saisie = ''; maj(); }
    };
    for (const ch of ['1', '2', '3', '4', '5', '6', '7', '8', '9', '←', '0', 'OK']) {
      const b = mk('button', {
        font: 'inherit', fontSize: '20px', padding: '10px 0', cursor: 'pointer', color: INK,
        background: 'linear-gradient(#f6e08f, #b8902f)', border: `1px solid ${INK}`
      }, grille, ch);
      b.addEventListener('click', () => tape(ch));
    }
    mk('div', { fontSize: '12px', color: '#b8a582', marginTop: '12px' }, p, 'Clavier : chiffres, ← effacer, Entrée valider · Échap : fermer');
    p.tape = tape;
    maj();
  }

  function toucheEscape(k, e) {
    if (e.repeat) return;
    if (esc.gagne) { if (k === 'Enter') { const r = esc.r; esc = null; finSecret(r, true); } return; }
    if (panneau) {
      if (k === 'Escape') fermerPanneau();
      else if (panneau.valider) { if (k === 'Enter') panneau.valider(); }   // énigme : on laisse taper dans le champ
      else if (/^[0-9]$/.test(k)) panneau.tape(k);
      else if (k === 'Backspace') panneau.tape('←');
      else if (k === 'Enter') panneau.tape('OK');
      return;
    }
    if (k === 'Escape') { const r = esc.r; esc = null; finSecret(r, false); }
  }

  /* ---------- Dessin du cabinet ---------- */
  function drawEscape() {
    const c = escCtx, s = esc;
    c.fillStyle = '#1f3b36'; c.fillRect(0, 0, DW, 400);
    c.fillStyle = 'rgba(212,175,55,.10)';
    for (let y = 20; y < 380; y += 30) for (let x = (y / 30) % 2 ? 15 : 0; x < DW; x += 30) {
      c.beginPath(); c.moveTo(x, y - 6); c.lineTo(x + 5, y); c.lineTo(x, y + 6); c.lineTo(x - 5, y); c.fill();
    }
    c.fillStyle = GOLD; c.fillRect(0, 0, DW, 8); c.fillRect(0, 300, DW, 5);
    c.fillStyle = '#3b2414'; c.fillRect(0, 305, DW, 95);
    for (let x = 10; x < DW; x += 120) { c.strokeStyle = '#5c3b22'; c.lineWidth = 2; c.strokeRect(x, 318, 100, 66); }
    for (let i = 0; i < 8; i++) {
      c.fillStyle = i % 2 ? '#8a5530' : '#7a4a28'; c.fillRect(0, 400 + i * 25, DW, 25);
      c.fillStyle = '#3a1f0c'; c.fillRect(0, 400 + i * 25, DW, 1);
      for (let x = (i % 2) * 70; x < DW; x += 140) c.fillRect(x, 400 + i * 25, 1, 25);
    }
    const H = HOTSPOTS;

    // Tapis
    c.fillStyle = '#7a1622'; c.beginPath(); c.ellipse(290, 505, 180, 48, 0, 0, Math.PI * 2); c.fill();
    c.strokeStyle = GOLD; c.lineWidth = 3; c.beginPath(); c.ellipse(290, 505, 160, 38, 0, 0, Math.PI * 2); c.stroke();
    c.strokeStyle = '#d9a441'; c.lineWidth = 1.5; c.beginPath(); c.ellipse(290, 505, 90, 20, 0, 0, Math.PI * 2); c.stroke();
    if (s.tapisSouleve) {
      c.fillStyle = '#5a0f18'; c.beginPath(); c.moveTo(420, 480); c.lineTo(470, 505); c.lineTo(440, 530); c.closePath(); c.fill();
      c.fillStyle = CREAM; c.fillRect(430, 535, 26, 16);
    }

    // Tableau (penche une fois la devinette résolue)
    c.save();
    if (s.trouve[0]) { c.translate(185, 167); c.rotate(-0.12); c.translate(-185, -167); }
    c.fillStyle = '#b8902f'; c.fillRect(H.tableau.x, H.tableau.y, H.tableau.w, H.tableau.h);
    c.fillStyle = '#5e4610'; c.fillRect(H.tableau.x + 10, H.tableau.y + 10, H.tableau.w - 20, H.tableau.h - 20);
    const sky = c.createLinearGradient(0, 102, 0, 232); sky.addColorStop(0, '#e8a65a'); sky.addColorStop(1, '#5a3a5c');
    c.fillStyle = sky; c.fillRect(H.tableau.x + 14, H.tableau.y + 14, H.tableau.w - 28, H.tableau.h - 28);
    c.fillStyle = '#2b1d2c'; c.beginPath(); c.moveTo(94, 228); c.lineTo(150, 160); c.lineTo(200, 200); c.lineTo(240, 150); c.lineTo(276, 228); c.fill();
    c.restore();
    c.fillStyle = CREAM; c.fillRect(268, 228, 26, 18);                         // coin du billet qui dépasse

    // Horloge : tourne follement tant que la devinette n'est pas résolue, puis s'arrête
    const hc = { x: H.horloge.x + 60, y: H.horloge.y + 60 };
    c.fillStyle = '#5c3b22'; c.beginPath(); c.arc(hc.x, hc.y, 56, 0, Math.PI * 2); c.fill();
    c.fillStyle = '#f4ecd8'; c.beginPath(); c.arc(hc.x, hc.y, 46, 0, Math.PI * 2); c.fill();
    c.strokeStyle = GOLD; c.lineWidth = 3; c.beginPath(); c.arc(hc.x, hc.y, 52, 0, Math.PI * 2); c.stroke();
    c.fillStyle = INK; c.font = '11px Georgia'; c.textAlign = 'center'; c.textBaseline = 'middle';
    ['XII', 'III', 'VI', 'IX'].forEach((n, i) => { const a = -Math.PI / 2 + i * Math.PI / 2; c.fillText(n, hc.x + Math.cos(a) * 36, hc.y + Math.sin(a) * 36); });
    const tt = s.trouve[0] ? 2.2 : performance.now() / 60;
    c.strokeStyle = INK; c.lineCap = 'round';
    c.lineWidth = 4; c.beginPath(); c.moveTo(hc.x, hc.y); c.lineTo(hc.x + Math.cos(tt / 12 - 1.2) * 24, hc.y + Math.sin(tt / 12 - 1.2) * 24); c.stroke();
    c.lineWidth = 2; c.beginPath(); c.moveTo(hc.x, hc.y); c.lineTo(hc.x + Math.cos(tt - 0.4) * 36, hc.y + Math.sin(tt - 0.4) * 36); c.stroke();

    // Bibliothèque (les livres verts sont à compter)
    const B = H.biblio;
    c.fillStyle = '#4a2e1a'; c.fillRect(B.x, B.y, B.w, B.h);
    c.fillStyle = '#2a170a'; c.fillRect(B.x + 8, B.y + 8, B.w - 16, B.h - 16);
    for (let row = 0; row < 3; row++) { c.fillStyle = '#4a2e1a'; c.fillRect(B.x + 8, B.y + 60 + row * 58, B.w - 16, 6); }
    for (const l of s.livres) {
      const y0 = B.y + 12 + l.row * 58;
      c.fillStyle = l.c; c.fillRect(l.x, y0 + 48 - l.h, l.w, l.h);
      c.fillStyle = 'rgba(255,255,255,.18)'; c.fillRect(l.x + 2, y0 + 48 - l.h + 4, 2, l.h - 8);
    }
    c.fillStyle = '#b8902f'; c.fillRect(B.x + B.w / 2 - 22, B.y + B.h - 10, 44, 7);   // étiquette en laiton

    // Coffret
    const K = H.coffre;
    c.fillStyle = '#5a3418'; c.fillRect(K.x, K.y + 28, K.w, K.h - 28);
    if (s.trouve[3]) {
      c.fillStyle = '#2a170a'; c.fillRect(K.x + 6, K.y + 30, K.w - 12, 20);
      c.fillStyle = '#7a4a24'; c.fillRect(K.x, K.y - 8, K.w, 20);
    } else {
      c.fillStyle = '#7a4a24'; c.beginPath(); c.moveTo(K.x, K.y + 30); c.quadraticCurveTo(K.x + K.w / 2, K.y - 6, K.x + K.w, K.y + 30); c.fill();
    }
    c.fillStyle = '#b8902f'; c.fillRect(K.x + 22, K.y + 10, 8, K.h - 10); c.fillRect(K.x + K.w - 30, K.y + 10, 8, K.h - 10);
    c.fillRect(K.x + K.w / 2 - 10, K.y + 40, 20, 20); c.fillStyle = '#1c1008'; c.fillRect(K.x + K.w / 2 - 3, K.y + 45, 6, 10);

    // Porte
    const D = H.porte;
    c.fillStyle = s.gagne ? '#f6e9c8' : '#3b2414'; c.fillRect(D.x, D.y, D.w, D.h);
    if (!s.gagne) {
      c.fillStyle = '#5c3b22'; c.fillRect(D.x + 14, D.y + 14, D.w - 28, D.h - 28);
      c.strokeStyle = '#2a170a'; c.lineWidth = 3; c.strokeRect(D.x + 26, D.y + 28, D.w - 52, 110); c.strokeRect(D.x + 26, D.y + 156, D.w - 52, 120);
      c.fillStyle = GOLD; c.beginPath(); c.arc(D.x + D.w - 30, D.y + 160, 8, 0, Math.PI * 2); c.fill();
      c.fillStyle = '#111'; c.fillRect(D.x + D.w / 2 - 22, D.y + 60, 44, 54);
      c.fillStyle = '#7dffa8'; c.font = '12px "Courier New"'; c.textAlign = 'center'; c.fillText('????', D.x + D.w / 2, D.y + 74);
      c.fillStyle = '#555'; for (let i = 0; i < 9; i++) c.fillRect(D.x + D.w / 2 - 15 + (i % 3) * 11, D.y + 84 + Math.floor(i / 3) * 9, 8, 6);
    }
    c.strokeStyle = GOLD_D; c.lineWidth = 6; c.strokeRect(D.x - 3, D.y - 3, D.w + 6, D.h + 3);

    if (s.survol && !s.gagne) {
      const h = H[s.survol];
      c.strokeStyle = 'rgba(255,230,150,.9)'; c.lineWidth = 2; c.setLineDash([8, 6]);
      c.strokeRect(h.x - 4, h.y - 4, h.w + 8, h.h + 8); c.setLineDash([]);
    }

    const v = c.createRadialGradient(DW * 0.45, 250, 120, DW * 0.45, 300, DW * 0.75);
    v.addColorStop(0, 'rgba(255,220,150,.06)'); v.addColorStop(1, 'rgba(0,0,0,.6)');
    c.fillStyle = v; c.fillRect(0, 0, DW, DH);

    // Interface
    c.fillStyle = 'rgba(20,10,8,.85)'; c.fillRect(14, 14, 470, 58);
    c.strokeStyle = GOLD; c.lineWidth = 2; c.strokeRect(15, 15, 468, 56);
    c.fillStyle = GOLD; c.font = '17px Georgia'; c.textAlign = 'left'; c.textBaseline = 'top';
    c.fillText('★ Relique secrète — La Salle Close', 28, 22);
    c.fillStyle = CREAM; c.font = '13px Georgia';
    c.fillText(`Cliquez sur les objets · Énigmes résolues : ${s.trouve.filter(Boolean).length} / 4 · Échap : quitter`, 28, 48);

    c.fillStyle = 'rgba(20,10,8,.85)'; c.fillRect(DW - 250, 14, 236, 58);
    c.strokeStyle = GOLD; c.strokeRect(DW - 249, 15, 234, 56);
    c.fillStyle = '#c9b48a'; c.font = '11px Georgia'; c.fillText('CARNET DU CODE', DW - 236, 22);
    c.fillStyle = '#7dffa8'; c.font = 'bold 24px "Courier New"';
    c.fillText(s.code.map((d, i) => (s.trouve[i] ? d : '_')).join(' '), DW - 236, 38);
    c.fillStyle = s.cle ? GOLD : 'rgba(201,180,138,.35)'; c.font = '13px Georgia'; c.textAlign = 'right';
    c.fillText(s.cle ? 'Clé dorée' : 'Inventaire vide', DW - 26, 46);

    if (s.msg) {
      c.font = '15px Georgia';
      const w = Math.min(DW - 40, c.measureText(s.msg).width + 40);
      c.fillStyle = 'rgba(20,10,8,.88)'; c.fillRect((DW - w) / 2, DH - 62, w, 44);
      c.strokeStyle = GOLD; c.strokeRect((DW - w) / 2 + 1, DH - 61, w - 2, 42);
      c.fillStyle = CREAM; c.textAlign = 'center'; c.textBaseline = 'middle';
      c.fillText(s.msg, DW / 2, DH - 40, DW - 60);
    }

    if (s.gagne) {
      c.fillStyle = 'rgba(20,10,8,.82)'; c.fillRect(0, 0, DW, DH);
      c.fillStyle = GOLD; c.textAlign = 'center'; c.textBaseline = 'middle';
      c.font = '34px Georgia'; c.fillText('Clic ! La porte s’ouvre…', DW / 2, DH / 2 - 30);
      c.fillStyle = CREAM; c.font = 'italic 18px Georgia';
      c.fillText(depuisAccueil ? 'Bien joué ! Entrée : retourner à l\u2019accueil' : 'Relique secrète découverte. Entrée : retourner au musée', DW / 2, DH / 2 + 16);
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
    const dansChamp = e.target && e.target.tagName === 'INPUT';      // laisser taper librement dans les réponses
    if ((k === 'Enter' || k === ' ') && !dansChamp) e.preventDefault();
    if (mode === 'start') {
      if (k === 'Enter' && !e.repeat) startGame();
    } else if (mode === 'carte') {
      if ((k === 'e' || e.code === 'KeyE' || k === 'Escape') && !e.repeat) fermerCarte();
    } else if (mode === 'victoire') {
      if (k === 'Enter' && !e.repeat && boutonVictoire) boutonVictoire.click();
    } else if (mode === 'escape') {
      toucheEscape(k, e);
    } else if (mode === 'maze') {
      if (k === 'e' || e.code === 'KeyE') { if (!e.repeat) ouvrirCarte(); }
      else if (k === 'Enter') { if (!e.repeat) { const r = relicInFront(); if (r) { if (r.produit) ouvrirBoutique(r.produit); else openFiche(r); } } }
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
  let erreurAffichee = false;
  function frame(now) {
    try { boucle(now); }
    catch (err) {                                      // une erreur s'affiche au lieu de figer le jeu
      console.error(err);
      if (!erreurAffichee) {
        erreurAffichee = true;
        mk('div', { color: '#ff8a80', fontSize: '13px', marginTop: '8px', maxWidth: '900px', textAlign: 'center' }, null,
          'Erreur : ' + (err && err.message ? err.message : err) + ' (mode : ' + mode + ')');
      }
      mode = 'maze';
    }
    requestAnimationFrame(frame);
  }
  function boucle(now) {
    const ms = Math.min(100, now - last); last = now;
    if (mode === 'maze') {
      update(ms / 1000);
      renderScene();
    } else if (mode === 'carte') {
      drawCarte();
    } else if (mode === 'escape' && esc && !esc.gagne) {
      drawEscape();                                    // anime l'horloge
    } else if (mode === 'platform') {
      acc += ms;
      while (acc >= 1000 / 60) { platformStep(); acc -= 1000 / 60; }
      platformRender();
    }
  }

  updateCounter();
  renderScene();       // décor visible derrière l'écran START
  showStart();
  requestAnimationFrame(frame);
})();
</script>
</body>
</html>