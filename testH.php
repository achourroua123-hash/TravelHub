<?php

$title = 'vol par detail';
$css = ''; // Ajout de la feuille de style externe
?>

<?php require_once('layouts/_head.php'); ?>
<body>

<?php require_once("layouts/_loading.php"); 
 include("layouts/_popup.php"); 
  require_once("layouts/_header1.php"); 
  ?>
<style>
.login-message {
 background-image: url(../img/home6/home6-banner-bg.png);

text-align: center;
background-repeat: no-repeat;
padding: 1px 1px 1px;
position: relative;

}

.login-message p {
margin: 0;
font-size: 16px;
}

</style>

<?php 

if(isset($_GET['id']) && isset($_GET['destination'])) {
    $destinationId = $_GET['id'];
    $destinationName = $_GET['destination'];
?>
<div class="destination-section pt-120 mb-120">
    
    
        <div class="container">
      
            <div class="row g-lg-4 gy-5">
            <div class="row g-4">
    <div class="col-lg-8">
    <div class="row mb-50">
            <div  class="section-title5">
               
                    <span>
                        Les Vols
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                            <g opacity="0.8">
                                <path
                                    d="M9.06226 11.3626L8.55838 13.7263L6.22997 20.0004L7.61194 19.7701L14.0678 11.3277C14.979 11.296 15.8626 11.2471 16.6304 11.1713C20.1826 10.82 19.9984 10.0002 19.9984 10.0002C19.9984 10.0002 20.1826 9.18031 16.6304 8.829C15.8626 8.7529 14.9789 8.70407 14.0678 8.67261L7.61197 0.229974L6.22997 -6.01907e-07L8.55838 6.27416L9.06226 8.6378C7.87942 8.6555 7.07898 8.68244 7.07898 8.68244C7.07898 8.68244 5.44724 8.7201 2.92253 9.28895L0.864093 6.43364L-0.000128074 6.43364L0.615287 9.90529C0.504522 9.93924 0.504522 10.0611 0.615287 10.0951L-0.000128385 13.5667L0.864093 13.5667L2.92253 10.7117C5.44724 11.2806 7.07898 11.3177 7.07898 11.3177C7.07898 11.3177 7.87942 11.3449 9.06226 11.3626Z" />
                                <path
                                    d="M13.4102 13.2575L13.4102 14.1895L9.96575 14.1895L9.96575 13.2575L13.4102 13.2575ZM13.4102 5.81414L13.4102 6.7458L9.96595 6.7458L9.96595 5.81414L13.4102 5.81414ZM11.0863 16.385L11.0863 17.3167L7.90291 17.3167L7.90291 16.385L11.0863 16.385ZM11.0863 2.68689L11.0863 3.61885L7.90291 3.61885L7.90291 2.68689L11.0863 2.68689Z" />
                            </g>
                        </svg>
                    </span>
                    <h2>Bienvenue à <?= $destinationName; ?></h2>
                
            </div>
        </div>
        
        <div class="destination-gallery mb-40 mt-40">
            <div class="gallery-img-wrap">
            <div class="row g-4">
            <?php
                                $imagesResult = $VolController->getImagesByVolId($destinationId);
                                // Vérifie si la requête SQL a réussi et s'il y a des résultats
                                if ($imagesResult !== false && $imagesResult->num_rows > 0) {
                                    while ($image = $imagesResult->fetch_assoc()) {
                                        ?>
                                        
                                        <img src="assets/img/vol/<?= $image['image']; ?>" alt="Destination Image"class="image-Render-Customert">
                                        <?php
                                    }
                                    ?>
                                    </div>
                                <?php
                                } else {
                                    // Gérer le cas où aucune image n'est disponible pour cette destination
                                    echo "<p>Aucune image disponible pour cette destination.</p>";
                                }
                                ?>
                                
            </div>
            
        </div>
        
    </div>
    <div class="col-lg-4">
        <div class="booking-form-wrap mb-40 ">
            <h4>Réservez Votre Vol</h4>
            <p>Embarquez pour une aventure inoubliable avec nos vols, offerts par notre agence de voyage TravelHub.</p>
            <form method="post">
    <?php 
    $Vol = $VolController->getVolById($_GET['id']);
    ?>
    <label class="form-check-label" for="checkIn">
        <span class="tour-date">
            <span class="start-date">
                <span>Lieu du vol :</span>
                <?= $Vol['depart']; ?>
            </span>
            <i class="bi bi-arrow-right"></i>
            <span class="end-date text-end">
                <?= $Vol['destination']; ?>
            </span>
        </span>
    </label>
   

    <label class="form-check-label" for="checkIn">
        <span class="tour-date">
            <span class="start-date">
                <span>Date du vol :</span>
                <?= $Vol['dateD']; ?>
            </span>
            <i class="bi bi-arrow-right"></i>
            <span class="end-date text-end">
                <?= $Vol['dateA']; ?>
            </span>
        </span>
    </label>

    <div class="form-inner mb-70">
        <label for="room_type">Les classes disponibles :</label>
        <div class="custom-select">
        <select name="classe" required>
    <option value="">Choisir une classe</option>
    <?php
    $classes = $VolController->getAllRoomsInVol1($Vol['idV']);
    if ($classes !== false) {
        foreach ($classes as $classeId) {
            $classe = $classevolController->getClasseById1($classeId);
            if ($classe !== false) {
                echo '<option value="' . $classe['idcl'] . '">' . $classe['nom'] .' : '. $classe['prix'] . '</option>';
            }
        }
    }
    ?>
</select>


            
            <span class="custom-arrow"></span>
        </div>
        <div class="form-inner mb-20">
<label>nembre du reservation <span></span></label>
<input name="nb"type="number" placeholder="nombre des personne dans cette reservation"required>
</div>
    

    <?php
    if (isset($_POST['envoyer'])) {
        $currentDate = date("Y-m-d");

        if ($_POST['nb']<1) {
            echo '<div style="color: red;">le nombre du personne doit etre minimum 1.</div>';}else{
        $classeId = $_POST['classe'];
        $s = $classevolController->getClasseByIdPrix($classeId);
        if (isset($_SESSION['user'])) {
            $user = $_SESSION['user'];
        if ($s !== false) {
            $prixT = $s['prix']*$_POST['nb'];
            $result = $ReservationController->ajouterReservations($ID, $currentDate, $Vol['destination'], 'vol', $Vol['idV'], $Vol['dateD'], $Vol['dateA'], $prixT, $classeId,$_POST['nb']);
            if ($result) {
                echo '<div style="color: green;">Réservation ajoutée avec succès</div>';
            } else {
                echo '<div style="color: red;">Échec de la réservation</div>';
            }
        } 
    }
              }  }

    ?>
<div class="col-lg-12">
                                        <div class="form-inner">
                                            <?php if (isset($_SESSION['user'])) { ?>
                                                <button class="primary-btn1 btn-hover" type="submit" name="envoyer">
                                                    Réserver maintenant
                                                </button>
                                            <?php } else { ?>
                                                <a  href="#" data-bs-toggle="modal" data-bs-target="#user-login" class="primary-btn1 btn-hover">Connectez-vous pour
                                                    réserver</a>
                                            <?php } ?>
                                        </div>
                                    </div>
</form>

        </div>
    </div>
</div>


                    <h3>Autre image du <?= $destinationName; ?>  </h3>
                    <style>
    .destination-card-img img {
        /* Retirez les dimensions initialement trop grandes */
        width: 4000%; 
        height: 7000%; 
        object-fit: cover; /* Pour remplir complètement le conteneur tout en conservant les proportions */
    }
    .destination-img img {
        height: 400px; /* Définir la hauteur souhaitée pour les images */
        width: 300px; /* Maintenir le rapport hauteur/largeur */
    }
    .invisible-text {
        display: none;
    }
</style>

<div class="row">
    <?php
    // Récupération des images par l'ID de galerie
    $imagesResult = $VolController->getImagesByGalerieId($destinationId);
    // Vérifie si la requête SQL a réussi et s'il y a des résultats
    if ($imagesResult !== false && $imagesResult->num_rows > 0) {
        while ($image = $imagesResult->fetch_assoc()) {
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="destination-img">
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
    </div>

   
    <div class="home6-activity-card-slider-section mb-120">
        <div class="container one">
            <div class="row mb-50">
                <div class="col-lg-12 d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="section-title5" >
                        <h3>Autres Vols</h3>
                    </div>
                    <div class="col-lg-12">
                        <div class="swiper activity-card-slider swiper-initialized swiper-horizontal swiper-backface-hidden">
                            <div class="swiper-wrapper" id="swiper-wrapper-cd5ac46e57cb8162" aria-live="polite">
                                <?php
                                // Obtenir tous les Vol disponibles
                                $allVol = $VolController->getAllVols();
                                
                                // Boucle à travers tous les Vol
                                foreach ($allVol as $Vol) {
                                    // Exclure le Vol spécifié (par exemple, celui avec l'id 123)
                                    if ($Vol['idV'] != $destinationId) {
                                       
                                        ?>
                                        <div class="swiper-slide swiper-slide-active" role="group" aria-label="1 / 7" style="width: 280.75px; margin-right: 15px;">
                                            <div class="category-card">
                                            <a href="package-details.php?id=<?= $Vol['idV']; ?>&destination=<?= $Vol['destination']; ?>" class="destination-card-img">
                                <img src="assets/img/vol/<?= $Vol['image']; ?>" alt=""class="image-Render-Customer">
                            </a>
                                                <div class="card-content">
                                                    
                                                    <h4>
                                                    <a href="package-details.php?id=<?= $Vol['idV']; ?>&destination=<?= $Vol['destination']; ?>&image=<?= $Vol['image']; ?>"> <?= $Vol['depart']; ?> / <?= $Vol['destination']; ?></a>
                                                    </h4>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                } ?>
                            </div>
                            <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                        </div>
                        <div class="slider-btn-grp two d-md-flex d-none justify-content-between">
                            <div class="slider-btn activity-card-slider-prev swiper-button-disabled" tabindex="-1" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-b639b4d210f51e7e10" aria-disabled="true">
                                <i class="bi bi-arrow-left"></i>
                            </div>
                            <a href="Vol.php" class="secondary-btn4">Découvrir les Vols</a>
                            <div class="slider-btn activity-card-slider-next" tabindex="0" role="button" aria-label="Next slide" aria-controls="swiper-wrapper-b639b4d210f51e7e10" aria-disabled="false">
                                <i class="bi bi-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
</div>
</div>
</div>
    <?php
}else {
    // Redirection ou gestion de l'erreur si les paramètres ne sont pas définis
    echo "<p> page n'existe pas.</p>";
}
?>


<?php require_once('layouts/_footer1.php'); ?>
<?php $js=''; // Ajout du fichier JavaScript externe ?>
<?php require_once('layouts/src.php'); ?>



<style>
.custom-select {
    position: relative;
    width: 100%;
}

.custom-select select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    background-color: #fff;
    font-size: 16px;
    appearance: none; /* Masquer le style par défaut du navigateur */
    -webkit-appearance: none;
    -moz-appearance: none;
}

.custom-select::after {
    content: '\25BC'; /* flèche déroulante */
    position: absolute;
    top: 50%;
    right: 10px;
    transform: translateY(-50%);
    pointer-events: none;
}

.custom-select select:focus {
    outline: none;
    border-color: #666;
}

</style>
</body>
</html>
