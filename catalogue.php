<?php
/*
 * Lecture des fiches produit : chaque fichier data/*.json devient un article.
 * Utilisé par index.php (vitrines du labyrinthe) et produit.php (la fiche).
 */
declare(strict_types=1);

function chargerCatalogue(): array
{
    $catalogue = [];
    foreach (glob(__DIR__ . '/data/*.json') ?: [] as $fichier) {
        $p = json_decode((string) file_get_contents($fichier), true);
        if (is_array($p) && isset($p['supermodelId'], $p['models'])) {
            $catalogue[(string) $p['supermodelId']] = $p;
        }
    }
    return $catalogue;
}

/*
 * Choix du « caméléon » à partir des données, jamais à partir de l'identifiant :
 * - technique : du matériel, ou un article coûteux (on compare, on règle, on vérifie) ;
 * - essentiel : tout le reste (on choisit vite une couleur, une taille, une quantité).
 */
function profilProduit(array $p): string
{
    $materiel = ($p['parentProductNatureLabel'] ?? '') === 'MATERIEL';
    $prix = (float) ($p['models'][0]['skus'][0]['price'] ?? 0);
    return ($materiel || $prix >= 200) ? 'technique' : 'essentiel';
}
