<?php
session_start();

$title = 'hotel par detail';
$css = '';
require_once ('layouts/_head.php'); ?>

<body>

    <?php require_once ("layouts/_loading.php");
    include ("layouts/_popup.php");
    require_once ("layouts/_header1.php");
    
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

    if (isset($_GET['id']) && isset($_GET['destination'])) {
        $destinationId = $_GET['id'];
        $destinationName = $_GET['destination'];
 ?>
         <div class="destination-section pt-120 mb-120">
            <div class="container">
                <div class="row g-lg-4 gy-5">
                    <div class="row g-4">
                       
                    <div class="row mb-50">
            <div  class="section-title5">
               
                    <span>
                        Les Hôtels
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
                                        $imagesResult = $HotelController->getImagesByHotelId($destinationId);
                                        // Vérifie si la requête SQL a réussi et s'il y a des résultats
                                        if ($imagesResult !== false && $imagesResult->num_rows > 0) {
                                            while ($image = $imagesResult->fetch_assoc()) {
                                                ?>
                                                
                                                <img src="assets/img/hotel/<?= $image['image']; ?>" alt="Image de destination">
                                                <?php
                                            }
                                        } else {
                                            // Gérer le cas où aucune image n'est disponible pour cette destination
                                            echo "<p>Aucune image disponible pour cet hôtel.</p>";
                                        }
                                        ?>
                                    </div>
                                

                                <h2>Le paradis sur terre</h2>
                                <?php
                                // Récupérer tous les hôtels
                                $allHotels = $HotelController->getAllHotels();

                                // Parcourir les hôtels pour trouver celui correspondant à l'ID de destination
                                foreach ($allHotels as $Hotel) {
                                    if ($Hotel['idH'] == $destinationId) {
                                        echo "<p>" . $Hotel['descript'] . "</p>";
                                        break; // Sortir de la boucle une fois que la description est affichée
                                    }
                                }
                                ?>
                            </div>
                        
                            </div>
                        
                    </div>


                    <h3>Localisation des villes en <?= $destinationName; ?> : </h3>
                    <style>
                        .destination-card-img img {
                            /* Retirez les dimensions initialement trop grandes */
                            width: 4000%;
                            height: 7000%;
                            object-fit: cover;
                            /* Pour remplir complètement le conteneur tout en conservant les proportions */
                        }

                        .destination-img img {
                            height: 400px;
                            /* Définir la hauteur souhaitée pour les images */
                            width: 300px;
                            /* Maintenir le rapport hauteur/largeur */
                        }

                        .invisible-text {
                            display: none;
                        }
                    </style>

                    <div class="row">
                        <?php
                        // Récupération des images par l'ID de galerie
                        $imagesResult = $HotelController->getImagesByGalerieId($destinationId);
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
        
        <div class="container">
    <div class="row mb-50">
            <div class="col-lg-12">
                <div class="section-title5 text-center">
                    <span>
                        Les Chambres
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                            <g opacity="0.8">
                                <path
                                    d="M9.06226 11.3626L8.55838 13.7263L6.22997 20.0004L7.61194 19.7701L14.0678 11.3277C14.979 11.296 15.8626 11.2471 16.6304 11.1713C20.1826 10.82 19.9984 10.0002 19.9984 10.0002C19.9984 10.0002 20.1826 9.18031 16.6304 8.829C15.8626 8.7529 14.9789 8.70407 14.0678 8.67261L7.61197 0.229974L6.22997 -6.01907e-07L8.55838 6.27416L9.06226 8.6378C7.87942 8.6555 7.07898 8.68244 7.07898 8.68244C7.07898 8.68244 5.44724 8.7201 2.92253 9.28895L0.864093 6.43364L-0.000128074 6.43364L0.615287 9.90529C0.504522 9.93924 0.504522 10.0611 0.615287 10.0951L-0.000128385 13.5667L0.864093 13.5667L2.92253 10.7117C5.44724 11.2806 7.07898 11.3177 7.07898 11.3177C7.07898 11.3177 7.87942 11.3449 9.06226 11.3626Z" />
                                <path
                                    d="M13.4102 13.2575L13.4102 14.1895L9.96575 14.1895L9.96575 13.2575L13.4102 13.2575ZM13.4102 5.81414L13.4102 6.7458L9.96595 6.7458L9.96595 5.81414L13.4102 5.81414ZM11.0863 16.385L11.0863 17.3167L7.90291 17.3167L7.90291 16.385L11.0863 16.385ZM11.0863 2.68689L11.0863 3.61885L7.90291 3.61885L7.90291 2.68689L11.0863 2.68689Z" />
                            </g>
                        </svg>
                    </span>
                    <h2>Tous Les Chambres du hotels <?= $destinationName; ?></h2>
                </div>
            </div>
        </div>
        <?php
$chambres = $HotelController->getAllRoomsInHotel($Hotel['idH']);

?>

<div class="row g-lg-4 gy-5 mb-70">
    <?php
    if ($chambres !== false) {
        foreach ($chambres as $chambre) {
    ?>
            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="destination-card3">
                    <a href="chambre-details.php?id=<?= $chambre['idCh']; ?>&destination=<?= urlencode($chambre['num']); ?>&image=<?= urlencode($chambre['image']); ?>" class="card-img">
                        <img src="assets/img/chambre/<?= $chambre['image']; ?>" alt=""class="image-Render-Customer">
                    </a>
                    <div class="destination-card-content">
                        <h4>
                            <a href="chambre-details.php?id=<?= $chambre['idCh']; ?>&destination=<?= urlencode($chambre['num']); ?>&image=<?= urlencode($chambre['image']); ?>">
                                Réserver
                            </a>
                        </h4>
                    </div>
                    <div class="batch">
                        <span>Chambre Numéro <?= $chambre['num']; ?></span>
                    </div>
                </div>
            </div>
    <?php
        }
    }
    ?>
    
<div class="container one mt-30">
    <div class="row">
        <div class="col-lg-12">
            <div class="slider-btn-grp two d-md-flex d-none justify-content-between">
            <div class="" >
                   
                   </div>
                <a href="hotel.php" class="secondary-btn4">Découvrir toutes les Hotes</a>
                <div class="" >
                   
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
        echo "<p>page nexiste pas</p>";
    }
    ?>


    <?php require_once ('layouts/_footer1.php'); ?>
    <?php $js = ''; // Ajout du fichier JavaScript externe ?>
    <?php require_once ('layouts/src.php'); ?>

    <script>
        // Sélectionnez toutes les images
        var images = document.querySelectorAll('.destination-card-img img');

        // Initialisez les variables pour stocker la largeur et la hauteur de l'image la plus petite et la plus grande
        var smallestWidth = Infinity;
        var largestHeight = 0;

        // Parcourez toutes les images pour trouver la plus petite largeur et la plus grande hauteur
        images.forEach(function (image) {
            var width = image.naturalWidth;
            var height = image.naturalHeight;

            smallestWidth = Math.min(smallestWidth, width);
            largestHeight = Math.max(largestHeight, height);
        });

        // Appliquez les dimensions correctes à chaque image
        images.forEach(function (image) {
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