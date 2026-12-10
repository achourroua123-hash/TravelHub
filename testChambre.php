
<div class="destination-location-gallery mb-120">
<div class="container">
<div class="row">
<div class="">
<h3>Autres Tours</h3>
</div>
<div class="col-lg-12 mb-60">
    <ul class="nav nav-pills" id="pills-tab" role="tablist">
        <?php
        $all = $TourController->getAllTours();
        $count = 0;
        $currentTourId =  $destinationId; // L'id du tour que vous avez déjà
        while ($Tour = mysqli_fetch_assoc($all) and $count < 6):
            if ($Tour['idT'] != $currentTourId) { // Vérifie si l'id du tour est différent du tour actuel
                $count++;
                ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $count === 1 ? 'active' : '' ?>" id="location<?= $count ?>-tab" data-bs-toggle="pill" data-bs-target="#location<?= $count ?>" data-id="<?= $Tour['idT'] ?>" type="button" role="tab" aria-controls="location<?= $count ?>" aria-selected="<?= $count === 1 ? 'true' : 'false' ?>">
                        <?= $Tour['destination']; ?>
                    </button>
                </li>
            <?php
            }
        endwhile;
        ?>
    </ul>
</div>


</div>
<div class="row">
    <div class="col-lg-12">
        <div class="tab-content" id="pills-tabContent">
            <?php
            $count = 0; // Initialiser le compteur à 0
            foreach ($all as $i => $Tour):
                if ($Tour['idT'] != $currentTourId && $count < 6) { // Vérifie si l'id du tour est différent du tour actuel et que nous n'avons pas encore affiché 6 tours
                    $count++;
                    ?>
                    <div class="tab-pane fade <?= $count === 1 ? 'show active' : '' ?>" id="location<?= $count ?>" role="tabpanel">
                        <div class="destination-gallery" id="imageContainer<?= $count ?>">
                            <div class="row">
                                <?php
                                $imagesResult = $TourController->getImagesByGalerieId($Tour['idT']);

                                // Vérifiez si la requête SQL a réussi et s'il y a des résultats
                                if ($imagesResult !== false && $imagesResult->num_rows > 0) {
                                    while ($image = $imagesResult->fetch_assoc()) {
                                        ?>
                                        <div class="col-lg-3 col-md-4 col-sm-6">
                                            <div class="destination-img ">
                                                <img src="assets/img/<?= $image['image']; ?>" alt="Destination Image" class="img-fluid">
                                            </div>
                                        </div>
                                        <?php
                                    }
                                } else {
                                    // Gérer le cas où aucune image n'est disponible pour cette destination
                                    echo "<div class='col'><p class='text-center'>Aucune image disponible pour cette destination.</p></div>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                <?php
                }
            endforeach;
            ?>
</div>
                </div>
            </div>
        </div>
    </div>
    