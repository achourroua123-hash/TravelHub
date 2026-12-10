<?php
session_start();
$title = 'reserver une vol';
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
<h3>Réservez Votre Vol</h3>
</div>
</div>
<div class="dashboard-profile-wrapper two">
<div class="dashboard-profile-tab-content">
<?php
                        // Vérifie si le formulaire a été soumis et si la clé 'nomT' est définie dans $_POST
                        if (isset($_POST['nomV'])) {
                            // Obtenez les informations sur le tour en utilisant l'ID du tour sélectionné
                            $VolInfo = $VolController->getVolById($_POST['nomV']);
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
<label>Lieu du vol</label>


<select name="nomV" onchange="this.form.submit()">
                    <option value="">les Vols</option>
                    <?php
                    $Vols = $VolController->getAllVols();
                    foreach ($Vols as $Vol):
                        $selected = isset($_POST['nomV']) && $_POST['nomV'] == $Vol['idV'] ? 'selected' : '';
                    ?>
                        <option value="<?= $Vol['idV']; ?>" <?= $selected; ?>><?= $Vol['depart']; ?>/<?= $Vol['destination']; ?></option>
                    <?php endforeach; ?>
                </select>
</div>
</div> 

<?php if (isset($VolInfo)) : ?>
<div class="col-md-6">
<div class="form-inner mb-30">
<label>Date Départ</label>
<input name="dateD" value="<?= $VolInfo['dateD']; ?>">
</div>
</div>
<div class="col-md-6">
<div class="form-inner mb-30">
<label>Date D'arrivée</label>
<input name="dateA" value="<?= $VolInfo['dateA']; ?>">
</div>
</div>

<div class="col-md-6 mb-30">
    <div class="form-inner">
        <label>Choisir la classe</label>
        <select name="classV">
            <option value="">less classe disponible</option>
            <?php
            $selectedClas = isset($_POST['classV']) ? $_POST['classV'] : '';
            $classes =  $VolController->getAllRoomsInVol($VolInfo['idV']);
            foreach ($classes as $class): ?>
                <option value="<?= $class['idcl']; ?>" <?= ($selectedClas == $class['idcl']) ? 'selected' : ''; ?>>
                    <?= $class['nom']; ?> : <?= $class['prix']; ?> DT
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>
<div class="col-md-6">
<div class="form-inner mb-30">
<label>le nembre du reservation</label>
<input name="nb" value=""required>
</div>
</div>

<?php  if (isset($_POST['envoyer'])) {
                                        $currentDate = date("Y-m-d");
                                        $s= $classevolController->getClasseByIdPrix($_POST['classV']);
                                        $prixT = $s['prix']*$_POST['nb'];
                                            $result = $ReservationController->ajouterReservations($_POST['idU'], $currentDate, $VolInfo['destination'], 'Vol', $VolInfo['idV'], $VolInfo['dateD'], $VolInfo['dateA'], $prixT,$_POST['classV'],$_POST['nb']);
                         
                                            if ($result) {
                                                echo '<div style="color: green;">Réservation ajoutée avec succès.</div>';
                                            } else {
                                                echo '<div style="color: red;">Échec de la réservation.</div>';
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
    <script>
        $(document).ready(function () {
            $('#search').keyup(function () {
                search_table($(this).val());
            });

            function search_table(value) {
                $('#tableVols tbody tr').each(function () {
                    var found = false;
                    $(this).find('th').each(function () {
                        if ($(this).text().toLowerCase().indexOf(value.toLowerCase()) !== -1) {
                            found = true;
                            return false; // Exit the inner loop if a match is found in this row
                        }
                    });
                    if (found) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            }
        });

    </script>
    </div>
</body>

</html>