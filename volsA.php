<?php
session_start();
$title = 'ajouter des Vols';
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
    
    <div class="main-content">
        <div class="row">
            <div class="col-xl-12">
                <div class="main-content-title-profile mb-50">
                    <div class="main-content-title">
                        <h3>Liste Des vols </h3>
                        <a href="volsA.php" class="btn btn-outline-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-arrow-counterclockwise" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2z"></path>
                                <path
                                    d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466">
                                </path>
                            </svg>
                            <span class="visually-hidden">Mettre à jour la page volsA.php</span>
                        </a>
                    </div>
                </div>
                <div class="recent-listing-area">
                    <div class="title-and-tab">
                        <?php 
           
           if(isset($_POST['ajouter'])) {
            // Vérifier si la date de départ est antérieure à la date d'arrivée
            if ($_POST['dateD'] > $_POST['dateA']) {
                echo '<div style="color: red;">La date de départ doit être antérieure à la date d\'arrivée.</div>';
            } else {
                $dateD = $_POST['dateD'];
                $dateA = $_POST['dateA'];
                $reservationExist = $VolController->checkReservationExistence($_POST['idA'], $dateD, $dateA);
                if ($reservationExist) {
                    echo '<div style="color: red;">Cette date du avion existe déjà.</div>';
                } else {
                    $result = $VolController->ajouterVol($_POST['depart'], $_POST['dateD'], $_POST['destination'], $_POST['dateA'], $_POST['idA'], 'active', $_POST['image']);
                    if ($result) {
                        echo '<div style="color: green;">vol ajoutée avec succès.</div>';
                    } else {
                        echo '<div style="color: red;">Échec de la vol.</div>';
                }
            }
        }
    }
     if(isset($_POST['edit'])) {
// Récupération des valeurs du formulaire
$idVol = $_POST['edit'];
$depart = $_POST['depart'];
$dateD = $_POST['dateD'];
$destination = $_POST['destination'];
$dateA = $_POST['dateA'];
$idA = $_POST['idA'];
$image = $_POST['image'];

// Vérification si la date de départ est antérieure à la date d'arrivée
if ($dateD > $dateA) {
echo '<div style="color: red;">La date de départ doit être antérieure à la date d\'arrivée.</div>';
} else {
// Vérification de l'existence de la réservation
$reservationExist = $VolController->checkReservationExistence($idA, $dateD, $dateA);
if ($reservationExist) {
echo '<div style="color: red;">Cette date du avion existe déjà.</div>';
} else {
// Appel à la fonction de modification de vol
$result = $VolController->modifierVol($_POST['depart'], $_POST['dateD'], $_POST['destination'], $_POST['dateA'], $_POST['idA'], $_POST['etat'], $_POST['image'], $_POST['edit']);
if ($result) {
    echo '<div style="color: green;">vol modifié avec succès.</div>';
} else {
    echo '<div style="color: red;">Échec de la vol modifié.</div>';
}
}
}
}
                        if (isset($_POST['Supprimer'])):
                            $result = $VolController->supprimerVol($_POST['Supprimer']);
                            if ($result) {
                                echo '<div style="color: green;">vol supprimé.</div>';
                            } else {
                                echo '<div style="color: red;">Échec de la vol .</div>';
                            }
                        endif;
                        ?>
                        <button type="button" class="btn btn-outline-success" data-bs-toggle="modal"
                            data-bs-target="#ajouter">Ajouter</button>
                        <div class="modal login-modal" id="ajouter" data-bs-keyboard="false" tabindex="-1"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-close-btn" data-bs-dismiss="modal"></div>
                                    <div class="modal-header">
                                        <img src="assets/img/accueil6.jpg" alt="">
                                    </div>
                                    <div class="modal-body">
                                        <div class="login-registration-form">
                                            <div class="form-title">
                                                <h2>Ajouter vol</h2>
                                            </div>
                                            <form method="post">
                                                <div class="form-inner mb-20">
                                                    <input name="depart" type="text" placeholder="Départ"class="form-control mb-3"required>
                                                    <input name="dateD" type="date" value="<?= date('Y-m-d'); ?>" required>
                                                    <input name="destination" type="text" placeholder="Destination"class="form-control mb-3"required>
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
                                                            <select name="idA"class="form-control mb-3"required>
                                                        <option>nom du l'avion</option>
                                                        <?php
                                                        $avions = $AvionController->getAllAvions();
                                                        foreach ($avions as $avion):
                                                            ?>
                                                        <option value="<?= $avion['idA']; ?>"><?= $avion['nom']; ?>
                                                        </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                   
                                                   
                                                    <label for="avatar" class="form-label">image</label>
                                                    <input name="image" type="file" placeholder="image"class="form-control mb-3"required>
                                                </div>
                                                <?php 
           
                if(isset($_POST['ajouter'])) {
                    // Vérifier si la date de départ est antérieure à la date d'arrivée
                    if ($_POST['dateD'] > $_POST['dateA']) {
                        echo '<div style="color: red;">La date de départ doit être antérieure à la date d\'arrivée.</div>';
                    } else {
                        $dateD = $_POST['dateD'];
                        $dateA = $_POST['dateA'];
                        $reservationExist = $VolController->checkReservationExistence($_POST['idA'], $dateD, $dateA);
                        if ($reservationExist) {
                            echo '<div style="color: red;">Cette date du avion existe déjà.</div>';
                        } else {
                            $result = $VolController->ajouterVol($_POST['depart'], $_POST['dateD'], $_POST['destination'], $_POST['dateA'], $_POST['idA'], 'active', $_POST['image']);
                            if ($result) {
                                echo '<div style="color: green;">vol ajoutée avec succès.</div>';
                            } else {
                                echo '<div style="color: red;">Échec de la vol.</div>';
                        }
                    }
                }
            }
            ?>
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
                        </label><input type="text" id="search" placeholder="recherche..." class="form-control">                    </div>
                    <div class="recent-listing-table">
                        <table id="tableVols" class="eg-table2">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Départ</th>
                                    <th>Date de départ</th>
                                    <th>Destination</th>
                                    <th>Date d'arrivée</th>
                                    <th>nom du avion</th>
                                    <th>Classe</th>
                                    <th>etat</th>
                                    <th><i class="fa fa-cog"></i></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                            $vols = $VolController->getAllVolss();

// Vérifiez si des vols ont été récupérés

    foreach ($vols as $i => $Vol):
        // Assurez-vous que la clé 'nom_avion' existe avant de l'afficher
        $nom_avion = isset($Vol['nom_avion']) ? $Vol['nom_avion'] : 'N/A';
?>
 <tr id="tableVolsRows">
 <th><img width=100 src="assets/img/vol/<?= $Vol['image']; ?>" alt></th>
        <th><?=$Vol['depart'];?></th>
        <th><?=$Vol['dateD'];?></th>
        <th><?=$Vol['destination'];?></th>
        <th><?=$Vol['dateA'];?></th>
        <th><?=$nom_avion;?></th> 
        <th>
        <select name="classe">
    <option value="">Sélectionnez une classe</option>
    <?php
    $classes = $VolController->getAllRoomsInVol($Vol['idV']);

    if ($classes !== false) {
        foreach ($classes as $classe) {
            // Obtenez la description de la chambre à partir de son ID
            $classeDetails = $classevolController->getClasseById($classe['idcl']);
            if ($classeDetails !== false) {
                echo '<option value="' . $classeDetails['idcl'] . '">' . $classeDetails['nom'] .' : '. $classeDetails['prix'] . '</option>';
            }
        }
    }
    ?>
</select>




</th> 
<th>
        <?php
        // Vérifier si la date de destination est inférieure à la date actuelle
        $dateDestination = strtotime($Vol['dateA']);
        $dateActuelle = time();
        if ($dateDestination < $dateActuelle) {
            // Si la date de destination est inférieure à la date actuelle, désactivez l'option
            echo "Désactive";
        } else {
            // Sinon, laissez l'option activée
            echo "Active";
        }
        ?>
    </th>
        

                                <th>

                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#afficher<?= $Vol['idV']; ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                          class="bi bi-file-text" viewBox="0 0 16 16">
                          <path
                            d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5M5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1z" />
                          <path
                            d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1" />
                        </svg>
                                    </button>
                                    <div class="modal login-modal" id="afficher<?= $Vol['idV']; ?>"
                                        data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                                                <div class="modal-header">
                                                    <img src="assets/img/vol/<?= $Vol['image']; ?>" alt>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="login-registration-form">
                                                        <div class="form-title">
                                                            <h2> un vol
                                                                <?= $Vol['idV']; ?>
                                                            </h2>
                                                        </div>
                                                        <form method="post">
                                                            <div class="form-inner mb-20">
                                                            <p>nom du avion :
                                                           <?=$nom_avion;?></p>
                                                                <p>Le prix de chaque classe :</p>
<?php
// Récupérer toutes les classes du vol
$classes = $VolController->getAllClasseInVol($Vol['idV']);

if ($classes !== false) {
    foreach ($classes as $classeId) {
        // Obtenir les détails de la classe à partir de son ID
        $classe = $classevolController->getclasseById($classeId);
        if ($classe !== false) {
            echo '<option value="'  . $classe['idcl'] . '">' . $classe['nom'] . '  ' . $classe['prix'] . '</option>';
        }
    }
}
?>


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
                                        data-bs-target="#modifier<?= $Vol['idV']; ?>"><i class="fa fa-pen"></i></button>
                                    <div class="modal login-modal" id="modifier<?= $Vol['idV']; ?>"
                                        data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-close-btn" data-bs-dismiss="modal"></div>
                                                <div class="modal-header">
                                                    <img src="assets/img/vol/<?= $Vol['image']; ?>" alt>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="login-registration-form">
                                                        <div class="form-title">
                                                            <h2>Modifier Vol (<?= $Vol['depart']; ?>)</h2>
                                                        </div>
                                                        <form method="post" >
                                                            <div class="form-inner mb-20">
                                                                <input name="depart" type="text" placeholder="Départ"
                                                                    value="<?= $Vol['depart']; ?>"class="form-control mb-3"required>
                                                                <input id="dateD" name="dateD" type="date"
                                                                    placeholder="Date de départ"
                                                                    value="<?= $Vol['dateD']; ?>"class="form-control mb-3"required>
                                                                <input name="destination" type="text"
                                                                    placeholder="Destination"
                                                                    value="<?= $Vol['destination']; ?>"class="form-control mb-3"required>
                                                                <input id="dateA" name="dateA" type="date"
                                                                    placeholder="Date d'arrivée"
                                                                    value="<?= $Vol['dateA']; ?>"class="form-control mb-3"required>
                                                                <select id="idA" name="idA"class="form-control mb-3"required>
                                                                    <option valeur="">nom du l'avion</option>
                                                                    <?php
                                                                            foreach ($avions as $avion):
                                                                                if ($avion['idA'] == $Vol['idA']) {
                                                                                    echo '<option value="' . $avion['idA'] . '" selected>' . $avion['nom'] . '</option>';
                                                                                } else {
                                                                                    echo '<option value="' . $avion['idA'] . '">' . $avion['nom'] . '</option>';
                                                                                }
                                                                            endforeach;
                                                                            ?>
                                                                </select>
 

                                                                   <label for="avatar" class="form-label">image</label>
                                                                <input name="image" type="file"
                                                                    value="<?= $Vol['image']; ?>"class="form-control mb-3"required>


                                                            </div>
                                                            <?php
                                                            if(isset($_POST['edit'])) {
                                                                // Récupération des valeurs du formulaire
                                                                $idVol = $_POST['edit'];
                                                                $depart = $_POST['depart'];
                                                                $dateD = $_POST['dateD'];
                                                                $destination = $_POST['destination'];
                                                                $dateA = $_POST['dateA'];
                                                                $idA = $_POST['idA'];
                                                                $image = $_POST['image'];
                                                                
                                                                // Vérification si la date de départ est antérieure à la date d'arrivée
                                                                if ($dateD > $dateA) {
                                                                echo '<div style="color: red;">La date de départ doit être antérieure à la date d\'arrivée.</div>';
                                                                } else {
                                                                // Vérification de l'existence de la réservation
                                                                $reservationExist = $VolController->checkReservationExistence($idA, $dateD, $dateA);
                                                                if ($reservationExist) {
                                                                echo '<div style="color: red;">Cette date du avion existe déjà.</div>';
                                                                } else {
                                                                // Appel à la fonction de modification de vol
                                                                $result = $VolController->modifierVol($_POST['depart'], $_POST['dateD'], $_POST['destination'], $_POST['dateA'], $_POST['idA'], $_POST['etat'], $_POST['image'], $_POST['edit']);
                                                                if ($result) {
                                                                    echo '<div style="color: green;">vol modifié avec succès.</div>';
                                                                } else {
                                                                    echo '<div style="color: red;">Échec de la vol modifié.</div>';
                                                                }
                                                                }
                                                                }
                                                                }
?>
                                                            <button type="submit" name="edit"
                                                                value="<?= $Vol['idV']; ?>"
                                                                class="login-btn mb-25">Enregistrer</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <button class="btn btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#supprimer<?= $Vol['idV']; ?>"><i
                                            class="fa fa-trash"></i></button>
                                    <div class="modal login-modal" id="supprimer<?= $Vol['idV']; ?>"
                                        data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                                                <div class="modal-header">
                                                    <img src="assets/img/vol/<?= $Vol['image']; ?>" alt>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="login-registration-form">
                                                        <div class="form-title">
                                                            <h2>Supprimer un Vol</h2>
                                                        </div>
                                                        <form method="post">
                                                            <div class="form-inner mb-20">
                                                                <p>Voulmez vous vraiment supprimer cette Vol ?</p>
                                                            </div>
                                                            <button type="submit" value="<?= $Vol['idV']; ?>"
                                                                name="Supprimer" class="login-btn mb-25">Oui</button>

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
                        <div id="paginationVol" class="pagination-area">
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
    $(document).ready(function() {
        $('#search').keyup(function() {
            search_table($(this).val());
        });

        function search_table(value) {
            $('#tableVols tbody tr').each(function() {
                var found = false;
                $(this).find('th').each(function() {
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