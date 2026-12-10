<?php
session_start();
$title = 'voiture';
$css = '';
require_once ('layouts/_head.php');
?>

<body>

    <?php
    require_once ("layouts/_loading.php");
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

<style>.destination-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover; 
}
</style>
<div class="destination-section pt-120 mb-120">
<div class="container">
    <div class="row mb-50">
            <div class="col-lg-12">
                <div class="section-title5 text-center">
                    <span>
                        Les Voitures
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                            <g opacity="0.8">
                                <path
                                    d="M9.06226 11.3626L8.55838 13.7263L6.22997 20.0004L7.61194 19.7701L14.0678 11.3277C14.979 11.296 15.8626 11.2471 16.6304 11.1713C20.1826 10.82 19.9984 10.0002 19.9984 10.0002C19.9984 10.0002 20.1826 9.18031 16.6304 8.829C15.8626 8.7529 14.9789 8.70407 14.0678 8.67261L7.61197 0.229974L6.22997 -6.01907e-07L8.55838 6.27416L9.06226 8.6378C7.87942 8.6555 7.07898 8.68244 7.07898 8.68244C7.07898 8.68244 5.44724 8.7201 2.92253 9.28895L0.864093 6.43364L-0.000128074 6.43364L0.615287 9.90529C0.504522 9.93924 0.504522 10.0611 0.615287 10.0951L-0.000128385 13.5667L0.864093 13.5667L2.92253 10.7117C5.44724 11.2806 7.07898 11.3177 7.07898 11.3177C7.07898 11.3177 7.87942 11.3449 9.06226 11.3626Z" />
                                <path
                                    d="M13.4102 13.2575L13.4102 14.1895L9.96575 14.1895L9.96575 13.2575L13.4102 13.2575ZM13.4102 5.81414L13.4102 6.7458L9.96595 6.7458L9.96595 5.81414L13.4102 5.81414ZM11.0863 16.385L11.0863 17.3167L7.90291 17.3167L7.90291 16.385L11.0863 16.385ZM11.0863 2.68689L11.0863 3.61885L7.90291 3.61885L7.90291 2.68689L11.0863 2.68689Z" />
                            </g>
                        </svg>
                    </span>
                    <h2>Tous Les Voitures</h2>
                </div>
            </div>
        </div>
            <div class="row g-lg-4 gy-5 mb-70">
                <?php
                $voitures = $VoitureController->getAllVoitures();
                if ($voitures !== false && $voitures->num_rows > 0) {
                    while ($voiture = $voitures->fetch_assoc()) {
                        // Afficher les informations sur le voiture
                        ?>
                        <div class="col-xl-3 col-lg-4 col-sm-6">
                            <div class="destination-card3">
                                <a href="transport-details.php?id=<?= urlencode($voiture['idVo']); ?>&destination=<?= urlencode($voiture['model']); ?>" class="destination-card-img">
                                    <img src="assets/img/voiture/<?= $voiture['image']; ?>" alt="">
                                </a>
                                <div class="destination-card-content">
                                    <h4><a href="transport-details.php?id=<?= urlencode($voiture['idVo']); ?>&destination=<?= urlencode($voiture['model']); ?>&image=<?= urlencode($voiture['image']); ?>"><?= $voiture['model']; ?></a></h4>
                                </div>
                                <div class="batch">
                                    <span><?= $voiture['prixParJour']; ?>DT</span>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<p>Aucune voiture disponible pour le moment.</p>";
                }
                ?>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <nav class="inner-pagination-area">
                        <ul class="pagination-list">
                            <li>
                                <a href="#" class="shop-pagi-btn"><i class="bi bi-chevron-left"></i></a>
                            </li>
                            <li>
                                <a href="#"class="active">1</a>
                            </li>
                            <li>
                                <a href="#" >2</a>
                            </li>
                            <li>
                                <a href="#">3</a>
                            </li>
                            <li>
                                <a href="#"><i class="bi bi-three-dots"></i></a>
                            </li>
                            <li>
                                <a href="#">6</a>
                            </li>
                            <li>
                                <a href="#" class="shop-pagi-btn"><i class="bi bi-chevron-right"></i></a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <?php
    require_once ('layouts/_footer1.php');
    $js = '';
    require_once ('layouts/src.php');
    ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            resizeImages();
        });

        function resizeImages() {
            var images = document.querySelectorAll('.destination-card-img img');
            var smallestWidth = 0;
            var largestHeight = Infinity;

            images.forEach(function (image) {
                var width = image.naturalWidth;
                var height = image.naturalHeight;

                if (width > smallestWidth) {
                    smallestWidth = width;
                }

                if (height < largestHeight) {
                    largestHeight = height;
                }
            });

            images.forEach(function (image) {
                image.style.width = smallestWidth + 'px';
                image.style.height = largestHeight + 'px';
            });
        }
    </script>

</body>
</html>
