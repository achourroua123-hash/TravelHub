<?php
session_start();
$title = 'Réserver Tour';
$css = '<link rel="stylesheet" href="assets/css/dashboard.css">';
require_once('layouts/_head.php');

require_once("layouts/_loading.php");
require_once("layouts/_header2.php");
require_once("layouts/sidebar.php");

// Vérifie si l'utilisateur est connecté
if (isset($_SESSION["user"]) && isset($_SESSION["user"]["nom"])) {
    $ID = $_SESSION["user"]["idU"];
?>
    <div class="login-message">
        <p><strong style="color: #63ab45;">Bonjour, <?= $_SESSION["user"]["nom"]; ?></strong></p>
    </div>
<?php } ?>
   

<div class="dashboard-wrapper">
    <div class="main-content">
        <div class="row">
            <div class="col-xl-12">
                <div class="main-content-title-profile mb-50">
                    <div class="main-content-title">
                        <h3>Réservez Votre Tour</h3>
                    </div>
                </div>
                <div class="dashboard-profile-wrapper two">
                    <div class="dashboard-profile-tab-content">
                        <?php
                        // Vérifie si le formulaire a été soumis et si la clé 'nomT' est définie dans $_POST
                        if (isset($_POST['nomT'])) {
                            // Obtenez les informations sur le tour en utilisant l'ID du tour sélectionné
                            $tourInfo = $TourController->getTourById($_POST['nomT']);
                        }

                        // Afficher le formulaire
                        ?>
                        <form method="post">
    <div class="row">
        <div class="col-md-6 mb-30">
            <div class="form-inner">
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
                <label>Destination du Tour</label>
                <select name="nomT" onchange="this.form.submit()">
                    <option value="">les tours</option>
                    <?php
                    $Tours = $TourController->getAllTours();
                    foreach ($Tours as $Tour):
                        $selected = isset($_POST['nomT']) && $_POST['nomT'] == $Tour['idT'] ? 'selected' : '';
                    ?>
                        <option value="<?= $Tour['idT']; ?>" <?= $selected; ?>><?= $Tour['destination']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <?php if (isset($tourInfo)) : ?>
            <div class="col-md-6">
                <div class="form-inner mb-30">
                    <label>Date du tour</label>
                    <input name="daterdv" value="<?= $tourInfo['daterdv']; ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-inner mb-30">
                    <label>Prix par personne</label>
                    <input name="prix" value="<?= $tourInfo['prix']; ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-inner mb-30">
                    <label>nembre du personne</label>
                    <input name="nb" value=""required>
                </div>
            </div>
       
    <?php  if (isset($_POST['envoyer'])) {
                                        $currentDate = date("Y-m-d");

                                        // Vérifier si l'utilisateur est connecté
                                        $prixTotal = $tourInfo['prix'] * $_POST['nb'];
                                            // Récupérer les données du formulaire et ajouter la réservation
                                            $result = $ReservationController->ajouterReservations($_POST['idU'], $currentDate, $tourInfo['destination'], 'Tour', $tourInfo['idT'], $tourInfo['daterdv'], $tourInfo['daterdv'], $prixTotal,$tourInfo['idU'],$_POST['nb']);
                                            // Afficher le message approprié en fonction du résultat de l'opération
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
</div>

<?php
require_once('layouts/_footer2.php');
$js = '';
require_once('layouts/src.php');
?>


</body>
</html>
