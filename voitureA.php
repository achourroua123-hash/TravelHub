<?php
session_start();
$title = 'voiture';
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
    
       

    <div class="main-content">
        <div class="row">
            <div class="col-xl-12">
                <div class="main-content-title-profile mb-50">
                    <div class="main-content-title">
                        <h3>Liste Des Voitures</h3>
                        <a href="voitureA.php" class="btn btn-outline-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-arrow-counterclockwise" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2z"></path>
                                <path
                                    d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466">
                                </path>
                            </svg>
                            <span class="visually-hidden">Mettre à jour la page voiture.php</span>
                        </a>
                    </div>
                </div>
                <div class="recent-listing-area">
                    <div class="title-and-tab">
                        <?php
                      
                       
           
                       if(isset($_POST['ajouter'])) {
                           // Vérifier si la date de départ est antérieure à la date d'arrivée
                           if ($_POST['prixParJour'] <0) {
                               echo '<div style="color: red;">le prix doit etre superieur a zero.</div>';
                           } else {
                            $result = $VoitureController->ajouterVoiture($_POST['reference'], $_POST['model'], $_POST['prixParJour'], $_POST['nbrPlace'], $_POST['nbrPorts'], $_POST['couleur'], $_POST['moteur'], $_POST['nbrCheval'], $_POST['image']);
                             if ($result) {
                              echo '<div style="color: green;">voiture ajouter</div>';
                            } else {
                              echo '<div style="color: red;">échec</div>';
                            }
                       }
                   }
                      if (isset($_POST['edit']))
                   {if ($_POST['prixParJour'] <0) {
                     echo '<div style="color: red;">le prix doit etre superieur a zero.</div>';
                 } else{
                    $result = $VoitureController->modifierVoiture($_POST['reference'], $_POST['model'], $_POST['prixParJour'], $_POST['nbrPlace'], $_POST['nbrPorts'], $_POST['couleur'], $_POST['moteur'], $_POST['nbrCheval'],  $_POST['image'], $_POST['edit']);
                    if ($result) {
                       echo '<div style="color: green;">voiture modifier</div>';
                     } else {
                       echo '<div style="color: red;">échec</div>';
                     }
                   }}
                        if (isset($_POST['supprimer'])):
                            $result = $VoitureController->supprimerVoiture($_POST['supprimer']);
                            if ($result) {
                                echo '<div style="color: green;">Voiture supprimée avec succès</div>';
                            } else {
                                echo '<div style="color: red;">Échec lors de la suppression de la voiture</div>';
                            }
                        endif;
                        ?>
                        <button type="button" class="btn btn-outline-success" data-bs-toggle="modal"
                            data-bs-target="#ajouter">Ajouter</button>
                        <div class="modal login-modal" id="ajouter" data-bs-keyboard="false" tabindex="-1"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                                    <div class="modal-header">
                                        <img src="assets/img/accueil6.jpg" alt>
                                    </div>
                                    <div class="modal-body">
                                        <div class="login-registration-form">
                                            <div class="form-title">
                                                <h2>Ajouter voiture</h2>
                                            </div>
                                            <form method="post">
                                                <div class="form-inner mb-20">
                                                    <input name="reference" type="text" placeholder="référence"class="form-control mb-3"required>
                                                    <input name="model" type="text" placeholder="modèle"class="form-control mb-3"required>
                                                    <input name="prixParJour" type="number" placeholder="prix par jour"class="form-control mb-3"required>
                                                  <?php  if(isset($_POST['ajouter'])) {
                           // Vérifier si la date de départ est antérieure à la date d'arrivée
                           if ($_POST['prixParJour'] <0) {
                               echo '<div style="color: red;">le prix doit etre superieur a zero.</div>';
                           } else {
                            $result = $VoitureController->ajouterVoiture($_POST['reference'], $_POST['model'], $_POST['prixParJour'], $_POST['nbrPlace'], $_POST['nbrPorts'], $_POST['couleur'], $_POST['moteur'], $_POST['nbrCheval'],  $_POST['image']);
                             if ($result) {
                              echo '<div style="color: green;">voiture ajouter</div>';
                            } else {
                              echo '<div style="color: red;">échec</div>';
                            }
                       }
                   }?>
                                                    <select name="nbrPlace"class="form-control mb-3"required>
                                                    <option value="">choisir nb place</option>
                                                    <option value="2">2</option>
                                                    <option value="5">5</option>
                                                    <option value="8">8</option>
                                                </select>              
                                                <select name="nbrPorts"class="form-control mb-3"required>
                                                    <option value="">choisir nb port</option>
                                                    <option value="2">2</option>
                                                    <option value="4">4</option>
                                                    <option value="6">6</option>
                                                </select>
                                                    <input name="couleur" type="text" placeholder="couleur"class="form-control mb-3"required>
                                                    <input name="moteur" type="text" placeholder="type de moteur"class="form-control mb-3"required>
                                                    <input name="nbrCheval" type="number"
                                                        placeholder="nombre de chevaux"class="form-control mb-3"required>
                                                        <label for="avatar" class="form-label">image</label>
                                                    <input name="image" type="file" placeholder="image"class="form-control mb-3"required>
                                                </div>
                                                <button type="submit" name="ajouter"
                                                    class="login-btn mb-25">Ajouter</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <label>
                            <h3>recherche</h3>
                        </label><input type="text" id="search" placeholder="recherche..." class="form-control">
                        <!-- Tableau des voitures -->
                    </div>
                    <div class="recent-listing-table">
                        <table id="tableVoitures" class="eg-table2">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Référence</th>
                                    <th>Modèle</th>
                                    <th>Prix par jour</th>
                                    <th>Nombre de places</th>
                                    <th>Nombre de portes</th>
                                    <th>Couleur</th>
                                    <th><i class="fa fa-cog"></i></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $all = $VoitureController->getAllVoitures();
                                foreach ($all as $i => $voiture):
                                    ?>
                                    <tr id="tableVoituresRows">
                                        <th><img width=80 src="assets/img/voiture/<?= $voiture['image']; ?>" alt></th>
                                        <th>
                                            <?= $voiture['reference']; ?>
                                        </th>
                                        <th>
                                            <?= $voiture['model']; ?>
                                        </th>
                                        <th>
                                            <?= $voiture['prixParJour']; ?>
                                        </th>
                                        <th>
                                            <?= $voiture['nbrPlace']; ?>
                                        </th>
                                        <th>
                                            <?= $voiture['nbrPorts']; ?>
                                        </th>
                                        <th>
                                            <?= $voiture['couleur']; ?>
                                        </th>
                                        <th>
                                            <button class="btn btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#afficher<?= $voiture['idVo']; ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-file-text" viewBox="0 0 16 16">
                                                    <path
                                                        d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5M5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1z" />
                                                    <path
                                                        d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1" />
                                                </svg>
                                            </button>
                                            <div class="modal login-modal" id="afficher<?= $voiture['idVo']; ?>"
                                                data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                                                        <div class="modal-header">
                                                            <img src="assets/img/voiture/<?= $voiture['image']; ?>" alt>
                                                        </div>
                                                        <?php
                                                        $voitureId = $voiture['idVo'];
                                                        $reservationDetails = $VoitureController->getReservationDetails($voitureId);
                                                        ?>
                                                        <div class="modal-body">
                                                            <div class="login-registration-form">
                                                                <div class="form-title">
                                                                    <h2> un Voiture
                                                                        <?= $voiture['idVo']; ?>
                                                                    </h2>
                                                                </div>
                                                                <form method="post">
                                                                    <div class="form-inner mb-20">
                                                                        <p> reference :
                                                                            <?= $voiture['reference']; ?>
                                                                        </p>
                                                                        <p> model :
                                                                            <?= $voiture['model']; ?>
                                                                        </p>
                                                                        <p> s'il ya un cheffeur alors ajouter son nom et son
                                                                            numéro :
                                                                        </p>
                                                                        <?php if ($reservationDetails !== false): ?>
                                                                            <p>Réservée :
                                                                                <?= $reservationDetails['idR']; ?>
                                                                            </p>
                                                                            <p>Date de reservation :
                                                                                <?= $reservationDetails['date']; ?>
                                                                            </p>
                                                                            <p>Date de début :
                                                                                <?= $reservationDetails['dateD']; ?>
                                                                            </p>
                                                                            <p>Date de fin :
                                                                                <?= $reservationDetails['dateF']; ?>
                                                                            </p>
                                                                            <p>le prix totele :
                                                                                <?= ($reservationDetails['dateF'] - $reservationDetails['dateD']) * $voiture['prix'] ?>
                                                                            </p>
                                                                            <p>id client :
                                                                                <?= $reservationDetails['idC']; ?>
                                                                            </p>
                                                                        <?php else: ?>
                                                                            <p>Non réservée</p>
                                                                        <?php endif; ?>

                                                                    </div>
                                                                    <button type="button" class="login-btn mb-25"
                                                                        data-bs-dismiss="modal">fermer</button>

                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <button class="btn btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#modifier<?= $voiture['idVo']; ?>"><i
                                                    class="fa fa-pen"></i></button>
                                            <div class="modal login-modal" id="modifier<?= $voiture['idVo']; ?>"
                                                data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                                                        <div class="modal-header">
                                                            <img src="assets/img/voiture/<?= $voiture['image']; ?>" alt>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="login-registration-form">
                                                                <div class="form-title">
                                                                    <h2>Modifier voiture (
                                                                        <?= $voiture['idVo']; ?>)
                                                                    </h2>
                                                                </div>
                                                                <form method="post">
                                                                    <div class="form-inner mb-20">
                                                                        <input name="reference" type="text"
                                                                            value="<?= $voiture['reference']; ?>"
                                                                            placeholder="référence"class="form-control mb-3"required>
                                                                        <input name="model" type="text"
                                                                            value="<?= $voiture['model']; ?>"
                                                                            placeholder="model"class="form-control mb-3"required>
                                                                        <input name="prixParJour" type="number"
                                                                            value="<?= $voiture['prixParJour']; ?>"
                                                                            placeholder="de jour"class="form-control mb-3"required>
                                                                            <select name="nbrPlace"class="form-control mb-3"required>
                                                    <option value="">choisir nb place</option>
                                                    <option value="2">2</option>
                                                    <option value="5">5</option>
                                                    <option value="8">8</option>
                                                </select>                                                   
                                                 <select name="nbrPorts"class="form-control mb-3"required>
                                                    <option value="">choisir nb port</option>
                                                    <option value="2">2</option>
                                                    <option value="4">4</option>
                                                    <option value="6">6</option>
                                                </select>
                                                                        <input name="couleur" type="text"
                                                                            value="<?= $voiture['couleur']; ?>"
                                                                            placeholder="le couleur"class="form-control mb-3"required>
                                                                        <input name="moteur" type="text"
                                                                            value="<?= $voiture['moteur']; ?>"
                                                                            placeholder="moteur"class="form-control mb-3"required>
                                                                        <input name="nbrCheval" type="number"
                                                                            value="<?= $voiture['nbrCheval']; ?>"
                                                                            placeholder="nb cheval"class="form-control mb-3"required>
                                                                            <label for="avatar" class="form-label">image</label>
                                                                        <input name="image" type="file"
                                                                            value="<?= $voiture['image']; ?>"class="form-control mb-3"required>
                                                                    </div>
                                                                  <?php  if (isset($_POST['edit']))
                   {if ($_POST['prixParJour'] <0) {
                     echo '<div style="color: red;">le prix doit etre superieur a zero.</div>';
                 } else{
                    $result = $VoitureController->modifierVoiture($_POST['reference'], $_POST['model'], $_POST['prixParJour'], $_POST['nbrPlace'], $_POST['nbrPorts'], $_POST['couleur'], $_POST['moteur'], $_POST['nbrCheval'], $_POST['image'], $_POST['edit']);
                    if ($result) {
                       echo '<div style="color: green;">voiture modifier</div>';
                     } else {
                       echo '<div style="color: red;">échec</div>';
                     }
                   }}?>
                                                                    <button type="submit" name="edit"
                                                                        value="<?= $voiture['idVo']; ?>"
                                                                        class="login-btn mb-25">Enregister</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <button class="btn btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#supprimer<?= $voiture['idVo']; ?>"><i
                                                    class="fa fa-trash"></i></button>
                                            <div class="modal login-modal" id="supprimer<?= $voiture['idVo']; ?>"
                                                data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                                                        <div class="modal-header">
                                                            <img src="assets/img/voiture/<?= $voiture['image']; ?>" alt>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="login-registration-form">
                                                                <div class="form-title">
                                                                    <h2>Supprimer voiture</h2>
                                                                </div>
                                                                <form method="post">
                                                                    <div class="form-inner mb-20">
                                                                        <p>Voulez-vous vraiment supprimer cette voiture ?
                                                                        </p>
                                                                    </div>
                                                                    <button type="submit" value="<?= $voiture['idVo']; ?>"
                                                                        name="supprimer"
                                                                        class="login-btn mb-25">Oui</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </th>
                                    </tr>
                                    <?php
                                endforeach;
                                ?>
                            </tbody>
                        </table>
                        <div class="pagination-area">
                            <ul class="paginations">
                                <li class="page-item active">
                                    <a href="#">1</a>
                                </li>
                                <li class="page-item">
                                    <a href="#">2</a>
                                </li>
                                <li class="page-item">
                                    <a href="#">3</a>
                                </li>
                            </ul>
                            <ul class="paginations-buttons">
                                <li>
                                    <a href="#">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="7" height="14"
                                            viewBox="0 0 7 14">
                                            <path d="M0 7.00008L7 0L2.54545 7.00008L7 14L0 7.00008Z"></path>
                                        </svg>
                                        Précédent
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                    Suivant
                                        <svg xmlns="http://www.w3.org/2000/svg" width="7" height="14" viewBox="0 0 7 14"
                                            fill="none">
                                            <path d="M7 7.00008L0 0L4.45455 7.00008L0 14L7 7.00008Z"></path>
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                        </div>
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
                $('#tableVoitures tbody tr').each(function () {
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
</body>

</html>