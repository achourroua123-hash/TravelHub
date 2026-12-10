<?php
session_start();
$title = 'Assistant IA';
$css = '';
require_once('layouts/_head.php');
require_once('ia/moteur_ia.php');

$question = isset($_GET['q']) && is_string($_GET['q']) ? trim(mb_substr($_GET['q'], 0, 200)) : '';
$criteres = null;
$resultats = [];

if ($question !== '') {
    $offres = ia_charger_offres($db);
    $criteres = ia_comprendre($question, $offres);
    $compris = $criteres['types'] || $criteres['lieux'] || $criteres['themes'] || $criteres['luxe']
        || $criteres['depart'] !== null || $criteres['budget'] !== null || $criteres['personnes'] !== null;
    if ($compris) $resultats = ia_recommander($offres, $criteres);
}

$pages = ['tour'=>'destination-details.php', 'hotel'=>'hotel-details.php',
          'vol'=>'package-details.php', 'voiture'=>'transport-details.php'];
$e = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); };
?>

<body>
    <?php
    require_once('layouts/_loading.php');
    include('layouts/_popup.php');
    require_once('layouts/_header1.php');
    ?>

    <div class="container pt-120 mb-120">
        <div class="text-center mb-4">
            <h2>Assistant IA de voyage</h2>
            <p>Décrivez votre envie, l'assistant cherche dans les offres TravelHub.</p>
        </div>

        <form method="get" class="row g-2 justify-content-center mb-3">
            <div class="col-md-8">
                <input type="text" name="q" class="form-control form-control-lg" maxlength="200" required
                       value="<?= $e($question) ?>" placeholder="Ex : hôtel à Dubaï pour 2 personnes">
            </div>
            <div class="col-auto"><button type="submit" class="primary-btn2">Chercher</button></div>
        </form>

        <p class="text-center">
            <?php foreach (['excursion histoire moins de 100 dt', 'vol depuis Tunis', 'voiture pour 5 personnes budget 600'] as $ex) { ?>
                <a class="badge bg-light text-dark m-1" href="assistant_ia.php?q=<?= urlencode($ex) ?>"><?= $e($ex) ?></a>
            <?php } ?>
        </p>

        <?php if ($criteres !== null) {
            $resume = [];
            if ($criteres['types']) $resume[] = 'type : ' . implode(', ', $criteres['types']);
            if ($criteres['lieux']) $resume[] = 'lieu : ' . implode(', ', $criteres['lieux']);
            if ($criteres['depart'] !== null) $resume[] = 'départ : ' . $criteres['depart'];
            if ($criteres['budget'] !== null) $resume[] = 'budget : ' . $criteres['budget'] . ' DT';
            if ($criteres['personnes'] !== null) $resume[] = 'personnes : ' . $criteres['personnes'];
            if ($criteres['themes']) $resume[] = 'envie : ' . implode(', ', array_keys($criteres['themes']));
            if ($criteres['luxe']) $resume[] = 'luxe';
        ?>
            <div class="alert alert-success">
                <?php if (!$resume) { ?>
                    Je n'ai pas compris la demande. Indiquez un type (hôtel, vol, tour, voiture), un lieu ou un budget.
                <?php } else { ?>
                    J'ai compris → <?= $e(implode(' | ', $resume)) ?>.
                    <?= $resultats ? '' : "Aucune offre ne correspond, essayez d'élargir la demande." ?>
                <?php } ?>
            </div>
        <?php } ?>

        <div class="row g-4">
            <?php foreach ($resultats as $r) {
                $lien = $pages[$r['type']] . '?' . http_build_query([
                    'id' => $r['id'],
                    'destination' => $r['type'] === 'vol' ? $r['lieu'] : $r['titre'],
                    'image' => $r['image'],
                ]);
            ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="assets/img/<?= $e($r['type']) ?>/<?= rawurlencode((string) $r['image']) ?>"
                             class="card-img-top" style="height:200px;object-fit:cover" alt="<?= $e($r['titre']) ?>">
                        <div class="card-body">
                            <span class="badge bg-success"><?= $e($r['type']) ?></span>
                            <h5 class="mt-2"><?= $e($r['titre']) ?></h5>
                            <p class="mb-1">
                                <?= $r['prix'] !== null ? 'À partir de ' . $e((float) $r['prix']) . ' DT' : 'Prix non renseigné' ?>
                            </p>
                            <?php if ($r['raisons']) { ?>
                                <small class="text-muted">Pourquoi : <?= $e(implode(', ', $r['raisons'])) ?></small>
                            <?php } ?>
                        </div>
                        <div class="card-footer bg-white border-0">
                            <a href="<?= $e($lien) ?>" class="primary-btn2">Voir l'offre</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <?php
    require_once('layouts/_footer1.php');
    $js = '';
    require_once('layouts/src.php');
    ?>
</body>

</html>
