<?php
session_start();
$title = 'reserver hotel';
$css = '<link rel="stylesheet" href="assets/css/dashboard.css">';
require_once ('layouts/_head.php');
?>

<body class="tt-magic-cursor style-2">





    <?php
    require_once ("layouts/_loading.php");
    require_once ("layouts/_header2.php");
    require_once ("layouts/sidebar.php");
    if(isset($_SESSION["user"]) && isset($_SESSION["user"]["nom"])){
        $ID = $_SESSION["user"]["idU"];
         ?>
         
         <div class="login-message">
          <p><strong style="color: #63ab45;">Bonjour, <?= $_SESSION["user"]["nom"]; ?></strong></p>
         </div>
        <?php } ?>
           
           
    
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
    
       


    <div class="dashboard-wrapper">

        <div class="main-content">
            <div class="row">
                <div class="col-xl-12">
                    <div class="main-content-title-profile mb-50">
                        <div class="main-content-title">
                            <h3>Réservez Votre hotel</h3>
                        </div>
                    </div>
                    <div class="dashboard-profile-wrapper two">
                        <div class="dashboard-profile-tab-content">
                        <?php
                        // Vérifie si le formulaire a été soumis et si la clé 'nomT' est définie dans $_POST
                        if (isset($_POST['nomH'])) {
                            // Obtenez les informations sur le tour en utilisant l'ID du tour sélectionné
                            $HotelInfo = $HotelController->getHotelById($_POST['nomH']);
                        }

                        // Afficher le formulaire
                        ?>
                            <form  method="post">
                                <div class="row">
                                    <div class="col-md-6  mb-30">
                                        <div class="form-inner ">
                                            <label>Client</label>
                                            <select name="idU" >
                    <option value="">les Clients</option>
                    <?php
                    $users = $UsersController->getAllUsers();
                    
                    foreach ($users as $user):
                        if ($user['type'] == 'client'):
                        $selected = isset($_POST['idU']) && $_POST['idU'] == $user['idU'] ? 'selected' : '';
                    ?>
                        <option value="<?= $user['idU']; ?>" <?= $selected; ?>><?= $user['nom']; ?></option>
                    <?php 
                     endif;
                endforeach;
             ?>
                </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-30">
                                        <div class="form-inner">
                                            <label>Lieu du hotel</label>
                                            <select name="nomH" onchange="this.form.submit()">
                                                <option value="">les hotels</option>
                                                <?php
                                                $hotels = $HotelController->getAllHotels();
                                                foreach ($hotels as $hotel):
                                                    $selected = isset($_POST['nomH']) && $_POST['nomH'] == $hotel['idH'] ? 'selected' : '';
                                                    ?>
                                                        <option value="<?= $hotel['idH']; ?>" <?= $selected; ?>><?= $hotel['nom']; ?></option>
                                                   
                                                    
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <?php if (isset($HotelInfo)) : ?>
                                    <div class="col-md-6 mb-30">
                                        <div class="form-inner">
                                            <label>chambre</label>
                                            <select name="chambreH">
            <option value="">les chambres</option>
            <?php
            $selectedChambre= isset($_POST['chambreH']) ? $_POST['chambreH'] : '';
            $chambres =  $HotelController->getAllRoomsInHotel($HotelInfo['idH']);
            foreach ($chambres as $chambre): ?>
                <option value="<?= $chambre['idCh']; ?>" <?= ($selectedChambre == $chambre['idCh']) ? 'selected' : ''; ?>>
                   numéro :  <?= $chambre['num']; ?> : <?= $chambre['prix']; ?> DT
                </option>
            <?php endforeach; ?>
        </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-30">
                                        <div class="form-inner">
                                            <label>logement</label>
                                            <select name="logementH">
            <option value="">les logement</option>
            <?php
            $selectedClas = isset($_POST['logementH']) ? $_POST['logementH'] : '';
            $loges =  $HotelController->getAllLogementInHotel($HotelInfo['idH']);
            foreach ($loges as $logess): ?>
                <option value="<?= $logess['idL']; ?>" <?= ($selectedClas == $logess['idL']) ? 'selected' : ''; ?>>
                    <?= $logess['nom']; ?> : <?= $logess['prix']; ?> DT
                </option>
            <?php endforeach; ?>
        </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
<div class="form-inner mb-30">
<label>Date Départ</label>
<input name="dateD" type="date" value="<?= date('Y-m-d'); ?>" required>
</div>
</div>
<div class="col-md-6">
<div class="form-inner mb-30">
<label>Date D'arrivée</label>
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
</div>
</div>
<?php
if(isset($_POST['envoyer'])) {
                    // Vérifier si la date de départ est antérieure à la date d'arrivée
                    if ($_POST['dateD'] > $_POST['dateA']) {
                        echo '<div style="color: red;">La date de départ doit être antérieure à la date d\'arrivée.</div>';
                    } else {
                        $dateD = $_POST['dateD'];
                        $dateA = $_POST['dateA'];
                        $reservationExist = $ReservationController->checkReservationExistence( $_POST['chambreH'], $dateD, $dateA);
                        if ($reservationExist) {
                            echo '<div style="color: red;">Cette réservation existe déjà.</div>';
                        } else {
                            $currentDate = date("Y-m-d");
                            $c= $ChambreController->getChambreByIdPrix($_POST['chambreH']);
                            $l= $LogementController->getLogementByIdPrix($_POST['logementH']);
                            $prixT = ($c['prix']* (strtotime($dateA) - strtotime($dateD)) / (60 * 60 * 24))+($l['prix']* (strtotime($dateA) - strtotime($dateD)) / (60 * 60 * 24));
                                $result = $ReservationController->ajouterReservations($_POST['idU'], $currentDate, $HotelInfo['nom'], 'Chambre', $HotelInfo['idH'], $dateD, $dateA, $prixT,$_POST['chambreH'],$_POST['logementH']);
                                                            if ($result) {
                                echo '<div style="color: green;">Réservation ajoutée avec succès.</div>';
                            } else {
                                echo '<div style="color: red;">Échec de la réservation.</div>';
                            }
                        }
                    }
                }?>
                                     <?php endif; ?>


                                </div>

                                
                                
<div class="form-inner">
        <button type="submit" class="primary-btn3" name="envoyer">Réserver</button>
    </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <?php
        require_once ('layouts/_footer2.php');
        $js = '';
        require_once ('layouts/src.php');

        ?>
 
  
</body>

</html>