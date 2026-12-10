<?php
session_start();
$title = 'Chambre details';
$css = '';
?>

<?php
require_once ('layouts/_head.php');
?>
<body>

<?php

require_once("layouts/_loading.php");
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

<div class="home6-banner-area mb-120">
    <div class="container">
        <div class="row g-lg-4 gy-5">
            <div class="col-lg-8"> 
            <?php 
// Récupérer tous les Chambres
$allChambres = $ChambreController->getAllChambres();

// Parcourir les Chambres pour trouver celui correspondant à l'ID de destination
foreach ($allChambres as $Chambre) {
    if ($Chambre['idCh'] == $destinationId) {
?>
<h2>Bienvenue dans la Chambre num <?= $Chambre['num']; ?></h2>
<?php 
        break; // Sortir de la boucle une fois que la chambre est trouvée
    }
}
?>

                <div class="destination-gallery mb-40 mt-40">
    <div class="gallery-img-wrap">
        <div class="row g-4">
    <?php
$imagesResult = $ChambreController->getImagesByChambreId($destinationId);
if ($imagesResult !== false && $imagesResult->num_rows > 0) {
        while ($image = $imagesResult->fetch_assoc()) {
            ?>
        <img src="assets/img/Chambre/<?= $image['image']; ?>" alt="Destination Image" style="width: 100%; height:100%;">
        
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

                
                <?php 
                // Récupérer tous les Chambres
                $allChambres = $ChambreController->getAllChambres();

                // Parcourir les Chambres pour trouver celui correspondant à l'ID de destination
                foreach ($allChambres as $Chambre) {
                    if ($Chambre['idCh'] == $destinationId) {
                        echo "<p>" . $Chambre['description'] . "</p>";
                        break; // Sortir de la boucle une fois que la description est affichée
                    }
                }
                ?>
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
                
           
            </div>

    
            <div class="col-lg-4">
    <div class="booking-form-wrap mb-40">
<h4>Réservez Votre Chambre</h4>
<p>Explorez le monde avec facilité grâce à nos visites guidées exceptionnelles chez TravelHub</p>

<div class="tab-content" id="v-pills-tabContent2">
<div class="tab-pane fade active show" id="v-pills-booking" role="tabpanel" aria-labelledby="v-pills-booking-tab">
<div class="sidebar-booking-form">

<?php
/*
// Vérifier si le formulaire a été soumis
if (isset($_POST['envoyer'])) {
    // Traitement du formulaire
    $currentDate = date("Y-m-d");
    $logementId = $_POST['logement'];
    $AId = $_POST['dateA'];
    $DId = $_POST['dateD'];

    // Récupérer le prix du logement sélectionné
    $logement = $LogementController->getLogementByIdPrix($logementId);

    if ($logement !== false) {
        // Calculer le prix total (logement + chambre)
        $prix = $logement['prix'] + $Chambre['prix'];

        // Vérifier si l'utilisateur est connecté
        if (isset($_SESSION['user'])) {
            $user = $_SESSION['user'];
            // Ajouter la réservation
            $result = $ReservationController->ajouterReservations($user['idU'], $currentDate, $hotelInfo['nom'], 'Chambre', $Chambre['idH'], $DId, $AId, $prix, $Chambre['idch'], $logementId);
            if ($result) {
                echo 'Réservation ajoutée avec succès';
            } else {
                echo 'Échec de la réservation';
            }
        } else {
            echo 'Veuillez vous connecter pour effectuer une réservation.';
        }
    } else {
        echo 'Impossible de récupérer les informations sur le prix du logement.';
    }
}*/
?>

<form method="post" onsubmit="return validateDates()">
    <?php 
    // Récupérer tous les Chambres
    $Chambre = $ChambreController->getChambreById($_GET['id']);
    // Vérifier si le formulaire a été soumis
    $hotelInfo = $HotelController->getHotelById($Chambre['idH']);

    ?>

    <div class="single-total mb-30">

        <span>Caractéristiques de l'hôtel <?= $hotelInfo['nom']; ?> </span>
        <p>
            Adresse : <?= $hotelInfo['adress']; ?><br>
            Numéro : <?= $hotelInfo['tel']; ?><br>
            Fax : <?= $hotelInfo['fax']; ?><br>
        </p>
    </div>
  <div class="Chambre-date-wrap mb-50">
  <h6>la chambre numéro : <span> <?=$Chambre['num'];?></span></h6>
        <h6>nembre de lit : <span> <?=$Chambre['nbPl'];?></span></h6>
        <h6>prix : <span> <?=$Chambre['prix'];?>DT</span></h6>
    </div>
    <div class="tour-date-wrap mb-50">
                                            <div class="form-check mb-25">
                                                <span class="form-group">
                                               

                                                <div class="tour-date-wrap mb-50">
        <h6>Choisir votre date de départ :</h6>
        <div class="form-check mb-25">
            <span class="form-group">
            <input name="dateD" type="date" value="<?= date('Y-m-d'); ?>" required>
            </span>
        </div>
    </div>

    <div class="tour-date-wrap mb-50">
    <h6>Choisir votre date d'arrivée :</h6>
    <div class="form-check mb-25">
        <span class="form-group">
            <?php
            // Vérifier si $_POST['dateD'] est défini et non vide
            if(isset($_POST['dateD']) && !empty($_POST['dateD'])) {
                // Convertir la date en timestamp et ajouter un jour (86400 secondes)
                $dateA = date('Y-m-d', strtotime($_POST['dateD'] . ' +1 day'));
            } else {
                // Si $_POST['dateD'] n'est pas défini ou vide, utiliser la date actuelle
                $dateA = date('Y-m-d', strtotime('+1 day'));
            }
            ?>
            <input name="dateA" type="date" value="<?= $dateA; ?>" required>
        </span>
    </div>
</div>
                                    <div class="form-inner mb-70">
                                        <label for="logement_type">Logements disponibles :</label>
                                        <div class="custom-select">
            <select name="logement" required>
                <option value="">Choisir une classe</option>
                                                          <?php
                                            $loges = $HotelController->getAllLogesInHotel($hotelInfo['idH']);
                                            if ($loges !== false) {
                                                foreach ($loges as $logeId) {
                                                    $loge = $LogementController->getLogementById($logeId);
                                                    if ($loge !== false) {
                                                        echo '<option value="' . $loge['nom'] . '">' . $loge['nom'] . ' - ' . $loge['prix'] . ' DT</option>';
                                                    }
                                                }
                                            }
                                            ?>
                                        </select>
                                                          
           
        </div>
    </div>

                                                </span>
                                            </div>
                                        </div>

                                        <?php
// Supposons que $ChambreController est une instance de votre ChambreController
$chambres = $ChambreController->getChambreByh($destinationId);

       
    

?>

<div class="col-lg-12">
        <div class="form-inner">
            <?php 
            if (isset($_SESSION['user'])) {
                if(isset($_POST['envoyer'])) {
                    // Vérifier si la date de départ est antérieure à la date d'arrivée
                    if ($_POST['dateD'] > $_POST['dateA']) {
                        echo '<div style="color: red;">La date de départ doit être antérieure à la date d\'arrivée.</div>';
                    } else {
                        $dateD = $_POST['dateD'];
                        $dateA = $_POST['dateA'];
                        $logementId = $_POST['logement'];
                        $reservationExist = $ReservationController->checkReservationExistence($Chambre['idCh'], $dateD, $dateA);
                        if ($reservationExist) {
                            echo '<div style="color: red;">Cette réservation existe déjà.</div>';
                        } else {
                            $user = $_SESSION['user'];
                            $currentDate = date("Y-m-d");
                            $logement = $LogementController->getLogementByIdPrix($logementId);
                            $prixTotal = ($Chambre['prix']+$logement) * (strtotime($dateA) - strtotime($dateD)) / (60 * 60 * 24);
                            $result = $ReservationController->ajouterReservations($user['idU'], $currentDate, $hotelInfo['nom'], 'Chambre', $Chambre['idH'],$dateD, $dateA, $prixTotal,$Chambre['idCh'], $logementId );
                            if ($result) {
                                echo '<div style="color: green;">Réservation ajoutée avec succès.</div>';
                            } else {
                                echo '<div style="color: red;">Échec de la réservation.</div>';
                            }
                        }
                    }
                }
            ?>
            <button class="primary-btn1 btn-hover" type="submit" name="envoyer">
                Réserver maintenant
            </button>
            <?php } else { ?>
                <a  href="#" data-bs-toggle="modal" data-bs-target="#user-login" class="primary-btn1 btn-hover">Connectez-vous pour
                    réserver</a>
            <?php } ?>
        </div>
    </div>
    <div id="errorMessage" style="color: red;"></div>
    
 
</form>

</div>
</div>

</div>
</div>


</div>

        </div>
    </div>
</div>


<div class="home6-activity-card-slider-section mb-120">
    <div class="container one">
        <div class="row mb-50">
            <div class="col-lg-12 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="section-title5" style="position: relative; top: -70px;">
                    <h2>Les autres chambres du <?= $hotelInfo['nom']; ?></h2>
                </div>
                <div class="col-lg-12">
                    <div class="swiper activity-card-slider swiper-initialized swiper-horizontal swiper-backface-hidden">
                        <div class="swiper-wrapper" id="swiper-wrapper-cd5ac46e57cb8162" aria-live="polite">
                            <?php
                                for ($i = 1; $i <= 7; $i++) {
                                    $chambre = $ChambreController->getHotelBeforeLast($i);
                                    if ($chambre !== $destinationId) {
                                    if ($chambre !== false) {
                            ?>
                            <div class="swiper-slide swiper-slide-active" role="group" aria-label="1 / 7" style="width: 280.75px; margin-right: 15px;">
                                <div class="category-card">
                                    <a href="chambre-details.php?id=<?= $chambre['idCh']; ?>&destination=<?= urlencode($chambre['num']); ?>" class="card-img">
                                        <img src="assets/img/chambre/<?= $chambre['image']; ?>" alt class="img-fluid image-Render-Customer">
                                    </a>
                                    <div class="card-content">
                                    <div class="icon">
                                    <span>reserver</span>

    </div>
                                        <h4>
                                            <a href="chambre-details.php?id=<?= $chambre['idCh']; ?>&destination=<?= urlencode($chambre['num']); ?>&image=<?= urlencode($chambre['image']); ?>">
                                            Chambre Numéro <?= $chambre['num']; ?><br>
                                            </a>
                                        </h4>
                                    </div>
                                    
                                </div>
                            </div>
                            <?php
                                    }
                                }
                                }
                               ?>
                            
                        </div>
                        <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                        <div class="container one mt-30">
            <div class="row">
                <div class="col-lg-12">
                    <div class="slider-btn-grp two d-md-flex d-none justify-content-between">
                        <div class="slider-btn activity-card-slider-prev swiper-button-disabled" tabindex="-1" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-bcdff5d5bcb4139e" aria-disabled="true">
                            <i class="bi bi-arrow-left"></i>
                        </div>
                        <a href="hotel-details.php?id=<?= $hotelInfo['idH']; ?>&destination=<?= urlencode($hotelInfo['nom']); ?>" class="primary-btn2">retour a le hotel </a>
                        <div class="slider-btn activity-card-slider-next" tabindex="0" role="button" aria-label="Next slide" aria-controls="swiper-wrapper-d37f75da0e62a14a" aria-disabled="false">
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

<div class="home6-tourpack-section mb-120">
    <div class="container one">
        <div class="row mb-50">
            <div class="col-lg-12 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="section-title5">
                    <h2>Autres hôtels</h2>
                </div>
            </div>
        </div>
        <div class="package-card-slider-wrap mb-50">
            <div class="row">
                <div class="col-lg-12">
                    <div class="swiper home6-package-card-slider">
                        <div class="swiper-wrapper">
                            <?php
                                for ($i = 1; $i <= 7; $i++) {
                                    $hotel = $HotelController->getHotelBeforeLast($i);
                                    if ($hotel !== false) {
                            ?>
                            <div class="swiper-slide">
                                <div class="package-card style-2">
                                    <div class="package-card-img-wrap">
                                        <a href="hotel-details.php?id=<?= $hotel['idH']; ?>&destination=<?= urlencode($hotel['nom']); ?>&image=<?= urlencode($hotel['image']); ?>" class="card-img">
                                            <img src="assets/img/hotel/<?= $hotel['image']; ?>" alt="">
                                        </a>
                                        <div class="batch">
                                            <span class="date">3 Jours / 4 Nuits</span>
                                            <div class="location">
                                                <ul class="location-list">
                                                    <li><a href="hotel-details.php?id=<?= $hotel['idH']; ?>&destination=<?= urlencode($hotel['nom']); ?>&image=<?= urlencode($hotel['image']); ?>"><?= $hotel['nom']; ?></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="package-card-content">
                                        <div class="card-content-top">
                                            <div class="location">
                                                <svg class="green-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
                                                    <path d="M8.99939 0C5.40484 0 2.48047 2.92437 2.48047 6.51888C2.48047 10.9798 8.31426 17.5287 8.56264 17.8053C8.79594 18.0651 9.20326 18.0646 9.43613 17.8053C9.68451 17.5287 15.5183 10.9798 15.5183 6.51888C15.5182 2.92437 12.5939 0 8.99939 0ZM8.99939 9.79871C7.19088 9.79871 5.71959 8.32739 5.71959 6.51888C5.71959 4.71037 7.19091 3.23909 8.99939 3.23909C10.8079 3.23909 12.2791 4.71041 12.2791 6.51892C12.2791 8.32743 10.8079 9.79871 8.99939 9.79871Z"/>
                                                </svg>
                                                <h5><a href="hotel-details.php?id=<?= $hotel['idH']; ?>&destination=<?= urlencode($hotel['nom']); ?>&image=<?= urlencode($hotel['image']); ?>"><?= $hotel['adress']; ?></a></h5>
                                            </div>
                                        </div>
                                        <div class="card-content-bottom">
                                            <div class="price-area">
                                                <h6>Plus d'informations:</h6>
                                                Fax: <?= $hotel['fax']; ?><br>
                                                Tel: <?= $hotel['tel']; ?><br>
                                            </div>
                                            <a href="hotel-details.php?id=<?= $hotel['idH']; ?>&destination=<?= urlencode($hotel['nom']); ?>&image=<?= urlencode($hotel['image']); ?>" class="primary-btn1">Réserver</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                                    }
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container one mt-30">
            <div class="row">
                <div class="col-lg-12">
                    <div class="slider-btn-grp two d-md-flex d-none justify-content-between">
                        <div class="slider-btn activity-card-slider-prev swiper-button-disabled" tabindex="-1" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-bcdff5d5bcb4139e" aria-disabled="true">
                            <i class="bi bi-arrow-left"></i>
                        </div>
                        <a href="hotel.php" class="secondary-btn4">Découvrir les Hôtels</a>
                        <div class="slider-btn activity-card-slider-next" tabindex="0" role="button" aria-label="Next slide" aria-controls="swiper-wrapper-d37f75da0e62a14a" aria-disabled="false">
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
</div>
</div>




<?php 


} else {
    // Redirection ou gestion de l'erreur si les paramètres ne sont pas définis
    echo "<p>Destination details not found.</p>";
}
require_once('layouts/_footer1.php');
$js='';
require_once('layouts/src.php');

?>




<script>
    // Sélectionnez toutes les images
    // Sélectionnez toutes les images
var images = document.querySelectorAll('.destination-card-img img');

// Initialisez les variables pour stocker la largeur et la hauteur de l'image la plus petite et la plus grande
var smallestWidth = Infinity;
var largestHeight = 0;

// Parcourez toutes les images pour trouver la plus petite largeur et la plus grande hauteur
images.forEach(function(image) {
    // Obtenez la largeur et la hauteur de chaque image
    var width = image.naturalWidth;
    var height = image.naturalHeight;

    // Mettez à jour la plus petite largeur si nécessaire
    smallestWidth = Math.min(smallestWidth, width);

    // Mettez à jour la plus grande hauteur si nécessaire
    largestHeight = Math.max(largestHeight, height);
});

// Appliquez les dimensions correctes à chaque image
images.forEach(function(image) {
    image.style.width = smallestWidth + 'px';
    image.style.height = largestHeight + 'px';
});

</script>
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