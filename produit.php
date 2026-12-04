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

$fonctions = [];
foreach ($p['functionalities'] ?? [] as $f) {
    $fonctions[$f['functionalityTitle']] = trim($f['functionalityValue']);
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

/* Carrousel : une carte par article du catalogue (premier coloris disponible) */
$cartes = [];
foreach ($catalogue as $cle => $article) {
    $dispo = array_values(array_filter($article['models'] ?? [], fn($m) => !empty($m['isModelAvailable'])));
    $m0 = $dispo[0] ?? [];
    $cartes[] = [
        'id'     => (string) $cle,
        'nature' => $article['natureLabel'] ?? '',
        'nom'    => $article['webLabel'] ?? '',
        'image'  => $m0['medias']['images']['product'][0]['url'] ?? '',
        'prix'   => isset($m0['skus'][0]['price'])
                        ? number_format((float) $m0['skus'][0]['price'], 2, ',', ' ') . ' €'
                        : '',
    ];
}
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
  .vitrine { display:flex; align-items:center; gap:8px; padding:14px 12px; background:var(--carte); border-bottom:1px solid var(--trait); }
  .rail { position:relative; flex:1; min-width:0; list-style:none; margin:0; padding:4px 2px 8px; display:flex; gap:14px; overflow-x:auto; scroll-snap-type:x mandatory; scrollbar-width:thin; }
  .diapo { flex:0 0 150px; display:flex; scroll-snap-align:start; }
  .diapo a { flex:1; display:flex; flex-direction:column; gap:4px; padding:10px; color:var(--texte); text-decoration:none; font-size:13px; background:var(--fond); border:1px solid var(--trait); border-radius:var(--rond); }
  .diapo a:hover { border-color:var(--accent); }
  .diapo a[aria-current="true"] { border-color:var(--accent); box-shadow:0 0 0 2px var(--accent); }
  .visuel { aspect-ratio:1; display:flex; align-items:center; justify-content:center; background:#fff; border-radius:var(--rond); overflow:hidden; }
  .visuel img { width:100%; height:100%; object-fit:contain; }
  .nature { font-size:11px; letter-spacing:1px; text-transform:uppercase; color:var(--doux); }
  .nom { font-weight:600; line-height:1.25; }
  .prix { margin-top:auto; font-weight:bold; color:var(--accent); }
  .fleche { flex:0 0 auto; width:40px; height:40px; padding:0; border-radius:50%; font-size:24px; line-height:1; }
  @media (max-width:520px) { .diapo { flex-basis:128px; } }
  .fiches-haut { display:flex; align-items:center; gap:10px; }
  .fiches-rail { flex:1; min-width:0; display:flex; overflow-x:auto; scroll-snap-type:x mandatory; scrollbar-width:none; }
  .fiches-rail::-webkit-scrollbar { display:none; }
  .fiche-slide { flex:0 0 100%; scroll-snap-align:start; padding:14px 12px; }
  .fiche-slide h3 { margin:0 0 10px; font-size:15px; letter-spacing:1px; text-transform:uppercase; color:var(--accent); }
  .fiche-slide p { margin:0; white-space:pre-line; line-height:1.6; }
  .fiches-bas { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:8px; }
  .fiche-points { display:flex; flex-wrap:wrap; gap:8px; }
  .fiche-points button { width:12px; height:12px; padding:0; border-radius:50%; border:1px solid var(--trait); background:transparent; }
  .fiche-points button[aria-current="true"] { background:var(--accent); border-color:var(--accent); }
  #ficheCompteur { font:600 14px ui-monospace,Consolas,monospace; color:var(--doux); white-space:nowrap; }
</style>
</head>
<body class="<?= $e($profil) ?>">

<nav aria-label="Boutique du musée">
  <strong>Boutique du Musée</strong>
  <a href="index.php" id="retour">← Retour au musée</a>
</nav>

<section class="vitrine" aria-label="Autres articles de la boutique">
  <button type="button" class="fleche" id="precedent" aria-label="Articles précédents">‹</button>
  <ul class="rail" id="rail">
    <?php foreach ($cartes as $carte): ?>
    <li class="diapo">
      <a href="produit.php?id=<?= $e($carte['id']) . $suffixe ?>"<?= $carte['id'] === $id ? ' aria-current="true"' : '' ?>>
        <span class="visuel"><?php if ($carte['image']): ?><img src="<?= $e($carte['image']) ?>" alt="" loading="lazy"><?php endif; ?></span>
        <span class="nature"><?= $e($carte['nature']) ?></span>
        <span class="nom"><?= $e($carte['nom']) ?></span>
        <span class="prix"><?= $e($carte['prix']) ?></span>
      </a>
    </li>
    <?php endforeach; ?>
  </ul>
  <button type="button" class="fleche" id="suivant" aria-label="Articles suivants">›</button>
</section>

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
    <div class="fiches-haut">
      <button type="button" class="fleche" id="ficheAvant" aria-label="Caractéristique précédente">‹</button>
      <div class="fiches-rail" id="ficheRail" tabindex="0" aria-label="Caractéristiques du produit">
        <?php foreach ($fonctions as $titre => $texte): ?>
        <article class="fiche-slide">
          <h3><?= $e($titre) ?></h3>
          <p><?= $e($texte) ?></p>
        </article>
        <?php endforeach; ?>
        <article class="fiche-slide">
          <h3>Tests en laboratoire et sur le terrain</h3>
          <p><?= $e($p['labTests'] ?? '') ?></p>
        </article>
      </div>
      <button type="button" class="fleche" id="ficheApres" aria-label="Caractéristique suivante">›</button>
    </div>
    <div class="fiches-bas">
      <div class="fiche-points" id="fichePoints"></div>
      <span id="ficheCompteur">1 / <?= count($fonctions) + 1 ?></span>
    </div>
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

  function image(url) {
    const zone = $('photo');
    zone.textContent = '';
    const img = new Image();
    img.alt = modele.nom;
    img.onerror = () => { zone.textContent = 'Photo indisponible'; };
    if (url) img.src = url; else img.onerror();
    zone.appendChild(img);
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

  couleurs(); tailles(); galerie(); afficherPanier();
})();
</script>
<script>
/* Carrousel des articles : flèches, centrage sur l'article en cours */
(() => {
  const rail = document.getElementById('rail');
  const avant = document.getElementById('precedent');
  const apres = document.getElementById('suivant');
  const pas = () => rail.clientWidth * 0.8;
  const majFleches = () => {
    avant.disabled = rail.scrollLeft <= 2;
    apres.disabled = rail.scrollLeft + rail.clientWidth >= rail.scrollWidth - 2;
  };
  avant.addEventListener('click', () => rail.scrollBy({ left: -pas(), behavior: 'smooth' }));
  apres.addEventListener('click', () => rail.scrollBy({ left: pas(), behavior: 'smooth' }));
  rail.addEventListener('scroll', majFleches, { passive: true });
  window.addEventListener('resize', majFleches);

  const courant = rail.querySelector('[aria-current="true"]');
  if (courant) {
    const li = courant.parentElement;
    rail.scrollLeft = li.offsetLeft - (rail.clientWidth - li.offsetWidth) / 2;
  }
  majFleches();
})();
</script>
<script>
/* Fiche technique en carrousel : une caractéristique à la fois */
(() => {
  const rail = document.getElementById('ficheRail');
  const avant = document.getElementById('ficheAvant');
  const apres = document.getElementById('ficheApres');
  const conteneurPoints = document.getElementById('fichePoints');
  const compteur = document.getElementById('ficheCompteur');
  const diapos = [...rail.children];
  const largeur = () => rail.clientWidth;

  diapos.forEach((_, i) => {
    const point = document.createElement('button');
    point.type = 'button';
    point.setAttribute('aria-label', `Aller à la caractéristique ${i + 1}`);
    point.addEventListener('click', () => rail.scrollTo({ left: i * largeur(), behavior: 'smooth' }));
    conteneurPoints.appendChild(point);
  });
  const points = [...conteneurPoints.children];

  const majAffichage = () => {
    const i = Math.min(diapos.length - 1, Math.max(0, Math.round(rail.scrollLeft / largeur())));
    points.forEach((pt, k) => pt.setAttribute('aria-current', k === i ? 'true' : 'false'));
    compteur.textContent = `${i + 1} / ${diapos.length}`;
    avant.disabled = i === 0;
    apres.disabled = i === diapos.length - 1;
  };

  avant.addEventListener('click', () => rail.scrollBy({ left: -largeur(), behavior: 'smooth' }));
  apres.addEventListener('click', () => rail.scrollBy({ left: largeur(), behavior: 'smooth' }));
  rail.addEventListener('scroll', majAffichage, { passive: true });
  window.addEventListener('resize', majAffichage);
  majAffichage();
})();
</script>
</body>
</html>
