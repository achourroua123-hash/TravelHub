<?php
/**
 * Assistant IA TravelHub : comprend une demande en français et classe les offres de la base.
 * IA symbolique (analyse du texte + score), sans API externe. Lecture seule sur la base.
 */

function ia_normaliser($texte)
{
    $t = mb_strtolower((string) $texte, 'UTF-8');
    $t = strtr($t, ['é'=>'e','è'=>'e','ê'=>'e','ë'=>'e','à'=>'a','â'=>'a','î'=>'i','ï'=>'i',
                    'ô'=>'o','ö'=>'o','û'=>'u','ù'=>'u','ü'=>'u','ç'=>'c','’'=>' ',"'"=>' ']);
    $t = str_replace('dubia', 'dubai', $t); // orthographe présente dans la base
    return ' ' . trim(preg_replace('/[^a-z0-9<]+/', ' ', $t)) . ' ';
}

function ia_contient($texte, array $mots)
{
    foreach ($mots as $mot) {
        if (preg_match('/ ' . preg_quote($mot, '/') . '(s|x)? /', $texte)) return true;
    }
    return false;
}

/* Lit toutes les offres et les met sous une même forme */
function ia_charger_offres(mysqli $db)
{
    $requetes = [
        'tour' => "SELECT idT AS id, destination AS titre, destination AS lieu, '' AS origine,
                          def AS texte, prix, NULL AS places, image FROM tours",
        'hotel' => "SELECT h.idH AS id, h.nom AS titre, h.adress AS lieu, '' AS origine,
                           h.descript AS texte, MIN(c.prix) AS prix, MAX(c.nbPl) AS places, h.image
                    FROM hotels h LEFT JOIN chambres c ON c.idH = h.idH
                    GROUP BY h.idH, h.nom, h.adress, h.descript, h.image",
        'vol' => "SELECT v.idV AS id, CONCAT(v.depart, ' / ', v.destination) AS titre, v.destination AS lieu,
                         v.depart AS origine, '' AS texte, MIN(c.prix) AS prix, NULL AS places, v.image
                  FROM vols v LEFT JOIN classev c ON c.idV = v.idV
                  WHERE v.etat = 'active'
                  GROUP BY v.idV, v.depart, v.destination, v.image",
        'voiture' => "SELECT idVo AS id, model AS titre, '' AS lieu, '' AS origine,
                             CONCAT_WS(' ', couleur, moteur) AS texte, prixParJour AS prix,
                             nbrPlace AS places, image FROM voitures",
    ];
    $offres = [];
    foreach ($requetes as $type => $sql) {
        $resultat = $db->query($sql);
        while ($resultat && $ligne = $resultat->fetch_assoc()) {
            $ligne['type'] = $type;
            $offres[] = $ligne;
        }
    }
    return $offres;
}

/* Extrait de la phrase : type d'offre, budget, nombre de personnes, lieu, envies */
function ia_comprendre($phrase, array $offres)
{
    $t = ia_normaliser($phrase);
    $c = ['types'=>[], 'budget'=>null, 'personnes'=>null, 'lieux'=>[], 'depart'=>null, 'themes'=>[], 'luxe'=>false];

    $types = [
        'hotel'   => ['hotel','chambre','hebergement','sejour','dormir'],
        'vol'     => ['vol','avion','billet','voler'],
        'voiture' => ['voiture','louer','vehicule'],
        'tour'    => ['tour','excursion','visite','visiter','guide','circuit'],
    ];
    foreach ($types as $type => $mots) {
        if (ia_contient($t, $mots)) $c['types'][] = $type;
    }

    if (preg_match('/ (?:moins de|maximum|max|budget(?: de)?|jusqu a|<) ?(\d+)/', $t, $m)
        || preg_match('/ (\d+) ?(?:dt|tnd|dinars?) /', $t, $m)) {
        $c['budget'] = (int) $m[1];
    }

    if (preg_match('/ (\d+) ?(?:personnes?|pers|places?|adultes?) /', $t, $m)) $c['personnes'] = (int) $m[1];
    elseif (ia_contient($t, ['couple','deux personnes'])) $c['personnes'] = 2;
    elseif (ia_contient($t, ['famille'])) $c['personnes'] = 4;

    // Les lieux connus viennent de la base elle-même
    foreach ($offres as $o) {
        if ($o['type'] === 'tour' || $o['type'] === 'vol') $noms = [$o['lieu'], $o['origine']];
        elseif ($o['type'] === 'hotel') $noms = explode(',', (string) $o['lieu']);
        else continue;

        foreach ($noms as $nom) {
            $n = trim(ia_normaliser(preg_replace('/\d+/', '', $nom)));
            if (strlen($n) < 3 || strpos($t, " $n ") === false) continue;
            if (strpos($t, " depuis $n ") !== false) $c['depart'] = $n;
            else $c['lieux'][$n] = $n;
        }
    }
    $c['lieux'] = array_values($c['lieux']);

    $themes = [
        'plage'    => ['plage','mer','balneaire','sable'],
        'histoire' => ['histoire','historique','romain','musee','archeologique','medina','culture'],
        'nature'   => ['nature','montagne','jardin','campagne'],
        'détente'  => ['detente','calme','relaxante','spa','repos'],
    ];
    foreach ($themes as $nom => $mots) {
        if (ia_contient($t, $mots)) $c['themes'][$nom] = $mots;
    }
    $c['luxe'] = ia_contient($t, ['luxe','luxueux','prestige','haut de gamme']);

    return $c;
}

function ia_raisons_envies(array $c)
{
    $r = ['offre de luxe'];
    foreach (array_keys($c['themes']) as $nom) $r[] = "thème : $nom";
    return $r;
}

/* Filtre selon les contraintes, puis classe par score et par prix */
function ia_recommander(array $offres, array $c, $limite = 6)
{
    $resultats = [];
    foreach ($offres as $o) {
        if ($c['types'] && !in_array($o['type'], $c['types'])) continue;
        $prix = $o['prix'] !== null ? (float) $o['prix'] : null;
        if ($c['budget'] !== null && ($prix === null || $prix > $c['budget'])) continue;
        if ($c['personnes'] !== null && $o['places'] !== null && $o['places'] < $c['personnes']) continue;

        $score = 0;
        $raisons = [];

        if ($c['lieux']) {
            $lieu = ia_normaliser($o['lieu']);
            $trouve = null;
            foreach ($c['lieux'] as $l) {
                if (strpos($lieu, " $l ") !== false) $trouve = $l;
            }
            if ($trouve === null) continue;
            $score += 5;
            $raisons[] = 'correspond à la destination';
        }
        if ($c['depart'] !== null && $o['type'] === 'vol') {
            if (trim(ia_normaliser($o['origine'])) !== $c['depart']) continue;
            $raisons[] = 'bon aéroport de départ';
        }

        $texte = ia_normaliser($o['titre'] . ' ' . $o['texte']);
        foreach ($c['themes'] as $nom => $mots) {
            if (ia_contient($texte, $mots)) { $score += 3; $raisons[] = "thème : $nom"; }
        }
        if ($c['luxe'] && ia_contient($texte, ['luxe','luxueux','prestige','haut de gamme'])) {
            $score += 3;
            $raisons[] = 'offre de luxe';
        }
        // Une envie demandée (plage, histoire, luxe...) écarte les offres sans rapport
        if (($c['themes'] || $c['luxe']) && !array_intersect_key(array_flip($raisons), array_flip(ia_raisons_envies($c)))) continue;
        if ($c['budget'] !== null) $raisons[] = 'dans votre budget';
        if ($c['personnes'] !== null && $o['places'] !== null) $raisons[] = "jusqu'à {$o['places']} places";

        $o['score'] = $score;
        $o['raisons'] = $raisons;
        $resultats[] = $o;
    }

    usort($resultats, function ($a, $b) {
        if ($a['score'] !== $b['score']) return $b['score'] - $a['score'];
        return ($a['prix'] ?? PHP_INT_MAX) <=> ($b['prix'] ?? PHP_INT_MAX);
    });

    return array_slice($resultats, 0, $limite);
}
