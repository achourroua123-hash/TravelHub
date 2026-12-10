<?php
session_start();
$title = 'reserver une Voiture';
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
        <?php }  ?>
           
            
    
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
<h3>Réservez Votre Voiture</h3>
</div>
</div>
<div class="dashboard-profile-wrapper two">
<div class="dashboard-profile-tab-content">
<?php
                        // Vérifie si le formulaire a été soumis et si la clé 'nomT' est définie dans $_POST
                        if (isset($_POST['voitureT'])) {
                            // Obtenez les informations sur le tour en utilisant l'ID du tour sélectionné
                            $VoitureInfo = $VoitureController->getVoitureById($_POST['voitureT']);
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
<label>la Voiture</label>


<select name="voitureT">
                                            <option value="">Sélectionnez une voiture</option>
                                            <?php
                                            $selectedVoiture = isset($_POST['voitureT']) ? $_POST['voitureT'] : '';
                                            $Voitures = $VoitureController->getAllVoitures();
                                            foreach ($Voitures as $Voiture): ?>
                                            <option value="<?= $Voiture['idVo']; ?>" <?= ($selectedVoiture == $Voiture['idVo']) ? 'selected' : ''; ?>>
                                                <?= $Voiture['model']; ?> : <?= $Voiture['prixParJour']; ?> DT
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
<?php if (isset($VoitureInfo)) : ?>
<?php
if(isset($_POST['envoyer'])) {
                    // Vérifier si la date de départ est antérieure à la date d'arrivée
                    if ($_POST['dateD'] > $_POST['dateA']) {
                        echo '<div style="color: red;">La date de départ doit être antérieure à la date d\'arrivée.</div>';
                    } else {
                        $dateD = $_POST['dateD'];
                        $dateA = $_POST['dateA'];
                        $reservationExist = $ReservationController->checkReservationExistence($VoitureInfo['idVo'], $dateD, $dateA);
                        if ($reservationExist) {
                            echo '<div style="color: red;">Cette réservation existe déjà.</div>';
                        } else {
                            $currentDate = date("Y-m-d");
                            $s=(strtotime($dateA) - strtotime($dateD)) / (60 * 60 * 24);
                            $prixTotal = $VoitureInfo['prixParJour'] * $s;
                            $result = $ReservationController->ajouterReservations($_POST['idU'], $currentDate, $VoitureInfo['model'], 'Voiture', $VoitureInfo['idVo'], $dateD, $dateA, $prixTotal, $VoitureInfo['prixParJour'],$s);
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