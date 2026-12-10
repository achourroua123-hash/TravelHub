<?php
 session_start();
$title = 'Tour detail';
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
<div class="destination-section pt-120 mb-120">
    <div class="container">
        
        <div class="row g-lg-4 gy-5">
            <div class="col-lg-8">                  
            <div class="row mb-50">
            <div  class="section-title5">
               
                    <span>
                        Les Tours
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
$imagesResult = $TourController->getImagesByTourId($destinationId);

// Vérifiez si la requête SQL a réussi et s'il y a des résultats
if ($imagesResult !== false && $imagesResult->num_rows > 0) {
        while ($image = $imagesResult->fetch_assoc()) {
            ?>

        <img src="assets/img/tour/<?= $image['image']; ?>" alt="Destination Image" style="width: 100%; height:100%;">
        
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
<h4>Réservez Votre Tour</h4>
<p>Explorez le monde avec facilité grâce à nos visites guidées exceptionnelles chez TravelHub</p>
<form method="post">
    <?php 
    // Récupérer tous les tours
    $tour = $TourController->getTourById($_GET['id']);
    ?>
    
  <div class="tour-date-wrap mb-50">
        <h6>Destination : <span><?=$tour['destination'];?></span></h6>
    </div>
    <div class="tour-date-wrap mb-50">
        <h6>Date de La Réservation : <span><?=$tour['daterdv'];?></span></h6>
    </div>
    <div class="tour-date-wrap mb-50">
        <h6>le prix du cette tour par personne : <span><?=$tour['prix'];?>  DT</span></h6>
    </div>
     <div class="tour-date-wrap mb-50">
<label>nembre du pérsonne <span></span></label>
<input name="to"type="number" placeholder="nombre des personne dans cette reservation"required>
</div>

    <?php  if (isset($_POST['envoyer'])) {
                                        $currentDate = date("Y-m-d");
                                        if ($_POST['to']<1) {
                                            echo '<div style="color: red;">le nombre du personne doit etre minimum 1.</div>';}else{
                                        // Vérifier si l'utilisateur est connecté
                                        if (isset($_SESSION['user'])) {
                                            $user = $_SESSION['user'];
                                            $tt=$tour['prix']*$_POST['to'];
                                            // Récupérer les données du formulaire et ajouter la réservation
                                            $result = $ReservationController->ajouterReservations($user['idU'], $currentDate, $tour['destination'], 'Tour', $tour['idT'], $tour['daterdv'], $tour['daterdv'],$tt,$tour['idU'],$_POST['to']);
                                            // Afficher le message approprié en fonction du résultat de l'opération
                                            if ($result) {
                                                echo '<div style="color: green;">Réservation ajoutée avec succès.</div>';
                                            } else {
                                                echo '<div style="color: red;">Échec de la réservation.</div>';
                                            }
                                        } }
                                    }?>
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

                <h2>Le paradis sur terre</h2>
                <?php 
                // Récupérer tous les tours
                $allTours = $TourController->getAllTours();

                // Parcourir les tours pour trouver celui correspondant à l'ID de destination
                foreach ($allTours as $tour) {
                    if ($tour['idT'] == $destinationId) {
                        echo "<p>" . $tour['def'] . "</p>";
                        break; // Sortir de la boucle une fois que la description est affichée
                    }
                }
                ?>
                <h3>Autre image du <?= $destinationName; ?> </h3>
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
                    // Récupérer les images par l'ID de galerie
                    $imagesResult = $TourController->getImagesByGalerieId($destinationId);

                    // Vérifier si la requête SQL a réussi et s'il y a des résultats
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
    </div>


    <div class="destination-location-gallery mb-120">
    <div class="home6-activity-card-slider-section mb-120">
        <div class="container one">
            <div class="row mb-50">
                <div class="col-lg-12 d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="section-title5" style="position: relative; top: -70px;">
                        <h2>Autres Tours</h2>
                    </div>
                    <div class="col-lg-12">
                        <div class="swiper activity-card-slider swiper-initialized swiper-horizontal swiper-backface-hidden">
                            <div class="swiper-wrapper" id="swiper-wrapper-cd5ac46e57cb8162" aria-live="polite">
                                <?php
                                // Obtenir tous les tours disponibles
                                $allTours = $TourController->getAllTours();
                                
                                // Boucle à travers tous les tours
                                foreach ($allTours as $tour) {
                                    // Exclure le tour spécifié (par exemple, celui avec l'id 123)
                                    if ($tour['idT'] != $destinationId) {
                                        $date = new DateTime($tour['daterdv']);
                                        ?>
                                        <div class="swiper-slide swiper-slide-active" role="group" aria-label="1 / 7" style="width: 280.75px; margin-right: 15px;">
                                            <div class="category-card">
                                                <a href="destination-details.php?id=<?= $tour['idT']; ?>&destination=<?= urlencode($tour['destination']); ?>" class="card-img">
                                                    <img src="assets/img/tour/<?= $tour['image']; ?>" alt class="img-fluid image-Render-Customer">
                                                </a>
                                                <div class="card-content">
                                                    <div class="icon">
                                                        <span><?= $tour['prix']; ?></span> DT
                                                    </div>
                                                    <h4>
                                                        <a href="destination-details.php?id=<?= $tour['idT']; ?>&destination=<?= urlencode($tour['destination']); ?>&image=<?= urlencode($tour['image']); ?>">
                                                            <?= $tour['destination']; ?><br>
                                                            <span><?= $date->format('d F'); ?></span>
                                                        </a>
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
                            <a href="tour.php" class="secondary-btn4">Découvrir les Tours</a>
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
</div>
</div>
    <?php
} else {
    // Redirection ou gestion de l'erreur si les paramètres ne sont pas définis
    echo "<p> page n'existe pas.</p>";
}
?>



<script>
    // Add event listeners to all tab links
    document.querySelectorAll('[data-bs-toggle="pill"]').forEach(item => {
        item.addEventListener('click', event => {
            // Fetch the tour images when a tab is clicked
            const tourId = event.target.getAttribute('data-id');
            fetchImages(tourId);
        });
    });

    function fetchImages(tourId) {
        const imageContainer = document.getElementById('imageContainer' + tourId);
        // Clear existing images
        imageContainer.innerHTML = '';

        // Fetch images based on the tour ID
        fetch('fetch_images.php?id=' + tourId)
            .then(response => response.json())
            .then(images => {
                images.forEach(image => {
                    const imageElement = document.createElement('div');
                    imageElement.classList.add('col-lg-3', 'col-md-4', 'col-sm-6');
                    imageElement.innerHTML = `
                        <div class="destination-img">
                            <img src="assets/img/${image.image}" alt="Destination Image" class="img-fluid">
                        </div>
                    `;
                    imageContainer.appendChild(imageElement);
                });
            })
            .catch(error => console.error('Error fetching images:', error));
    }
</script>





<?php 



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


</body>
</html> 