<?php
session_start();
$title = 'Logement';
$css = '<link rel="stylesheet" href="assets/css/dashboard.css">';
require_once('layouts/_head.php');
?>

<body class="tt-magic-cursor style-2">
    <?php
    require_once("layouts/_loading.php");
    require_once("layouts/_header2.php");
    require_once("layouts/sidebar.php");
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
                        <h3>LISTE Des Logement</h3>
                        <a href="logement.php" class="btn btn-outline-secondary">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-counterclockwise" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2z"></path>
            <path d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466"></path>
        </svg>
        <span class="visually-hidden">Mettre à jour la page logement.php</span>
    </a>
                    </div>
                </div>
                <div class="recent-listing-area">
                    <div class="title-and-tab">
                        <?php
                       
           
                        if(isset($_POST['ajouter'])) {
                            // Vérifier si la date de départ est antérieure à la date d'arrivée
                            if ($_POST['prix'] <0) {
                                echo '<div style="color: red;">le prix doit etre superieur a zero.</div>';
                            } else {
                                $result = $LogementController->ajouterAllLogement($_POST['nom'], $_POST['prix'], $_POST['idH']);
                                if ($result) {
                               echo '<div style="color: green;">logement ajouter</div>';
                             } else {
                               echo '<div style="color: red;">échec</div>';
                             }
                        }
                    }
                   
                           if (isset($_POST['edit']))
                        {if ($_POST['prix'] <0) {
                          echo '<div style="color: red;">le prix doit etre superieur a zero.</div>';
                      } else{
                        $result = $LogementController->ModiffierLogement($_POST['nom'],$_POST['prix'], $_POST['idH'],$_POST['edit']);
                        if ($result) {
                            echo '<div style="color: green;">logement modifier</div>';
                          } else {
                            echo '<div style="color: red;">échec</div>';
                          }
                        }}
                        if (isset($_POST['Supprimer'])):
                            $result = $LogementController->deleteLogement($_POST['Supprimer']);
                            if ($result) {
                                echo '<div style="color: green;">Logement supprimer</div>';
                            } else {
                                echo '<div style="color: red;">échec </div>';
                            }
                        endif;
                        ?>
                        <button type="button" class="btn btn-outline-success" data-bs-toggle="modal"data-bs-target="#ajouter">Ajouter</button>

                        <div class="modal login-modal" id="ajouter" data-bs-keyboard="false" tabindex="-1"aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                                    <div class="modal-header">
                                        <img src="assets/img/accueil6.jpg" alt>
                                    </div>
                                    <div class="modal-body">
                                        <div class="login-registration-form">
                                            <div class="form-title">
                                                <h2>Ajouter Logement</h2>
                                            </div>
                                            <form method="post">
                                                <div class="form-inner mb-20">
                                                    <input name="nom" type="text" placeholder="nom"class="form-control mb-3"required>
                                                   

                                                    <input name="prix" type="number" placeholder="prix"class="form-control mb-3"required>
                                                    <?php
                       
           
                        if(isset($_POST['ajouter'])) {
                            // Vérifier si la date de départ est antérieure à la date d'arrivée
                            if ($_POST['prix'] <0) {
                                echo '<div style="color: red;">le prix doit etre superieur a zero.</div>';
                            } else {
                                $result = $LogementController->ajouterAllLogement($_POST['nom'], $_POST['prix'], $_POST['idH']);
                                if ($result) {
                               echo '<div style="color: green;">logement ajouter</div>';
                             } else {
                               echo '<div style="color: red;">échec</div>';
                             }
                        }
                    }?>
                                                    <select name="idH"class="form-control mb-3"required>
                            <option value="">nom du le hotels</option>
                            <?php
                            $hotels = $HotelController->getAllHotels(); // Supposons que vous avez une méthode getAllchambres dans chambreController
                            foreach ($hotels as $hotel):
                              ?>
                              <option value="<?= $hotel['idH']; ?>">
                                <?= $hotel['nom']; ?>
                              </option>
                            <?php endforeach; ?>
                          </select>
                                                   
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
              <h3>Search</h3>
            </label><input type="text" id="search" placeholder="search..." class="form-control">
                    </div>
                    <div class="recent-listing-table">
                        <table class="eg-table2">
                            <thead>
                                <tr>
                               
                                    <th>Nom</th>
                                 
                                    <th>Prix</th>
                                    <th>nom du hotel</th>
                                   
                                    <th><i class="fa fa-cog"></i></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php

                                $all = $LogementController->getAllLogement();
                                foreach ($all as $i => $Logement):
                                    ?>
                                     
                                  <th>
                                            <?= $Logement['nom']; ?>
                                        </th>
                                        
                                        <th>
                                            <?= $Logement['prix']; ?>
                                        </th>
                                        <th><?= $LogementController-> getHotelNameForLogement($Logement['idL']); ?></th>
                                        <th>


                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#afficher<?= $Logement['idL']; ?>">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-text" viewBox="0 0 16 16">
        <path d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5M5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1z" />
        <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1" />
    </svg>
</button>
<div class="modal login-modal" id="afficher<?= $Logement['idL']; ?>" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="modal-close-btn mb-25" data-bs-dismiss="modal"></button>
            <div class="modal-body">
                <div class="login-registration-form">
                    <div class="form-title">
                        <h2>Un Logement <?= $Logement['idL']; ?></h2>
                    </div>
                    <form method="post">
                        <div class="form-inner mb-20">
                           


                        </div>
                        <button type="button" class="login-btn mb-25" data-bs-dismiss="modal">Fermer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
                                            <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modifier<?= $Logement['idL']; ?>"><i
                                                    class="fa fa-pen"></i></button>
                                            <div class="modal login-modal" id="modifier<?= $Logement['idL']; ?>"
                                                data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                     <div class="modal-content">
                                                     <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                                                     <div class="modal-header">
                                <img src="assets/img/avion1.jpg" alt>
                                </div>
                                                        <div class="modal-body">
                                                            <div class="login-registration-form">
                                                                <div class="form-title">
                                                                    <h2>Modifier Logement (
                                                                        <?= $Logement['nom']; ?>)
                                                                    </h2>
                                                                </div>
                                                                <form method="post">
                                                                    <div class="form-inner mb-20">
                                                                        <input name="nom" type="text"value="<?= $Logement['nom']; ?>"class="form-control mb-3"required>
                                                                        

                                                                       <input name="prix" type="number"value="<?= $Logement['prix']; ?>"class="form-control mb-3"required>
                                                                     <?php  if (isset($_POST['edit']))
                        {if ($_POST['prix'] <0) {
                          echo '<div style="color: red;">le prix doit etre superieur a zero.</div>';
                      } else{
                        $result = $LogementController->ModiffierLogement($_POST['nom'],$_POST['prix'], $_POST['idH'],$_POST['edit']);
                        if ($result) {
                            echo '<div style="color: green;">logement modifier</div>';
                          } else {
                            echo '<div style="color: red;">échec</div>';
                          }
                        }}?>
                                                                       <select id="idH" name="idH"class="form-control mb-3"required>
                                      <option value="">nom du Hotel</option>
                                      <?php
                                      $hotels = $HotelController->getAllHotels(); // Supposons que vous avez une méthode getAllchambres dans chambreController
                                      foreach ($hotels as $hotel):
                                        if ($hotel['idH'] == $Logement['idH']) {
                                          echo '<option value="' . $hotel['idH'] . '" selected>' . $hotel['nom'] . '</option>';
                                        } else {
                                          echo '<option value="' . $hotel['idH'] . '">' . $hotel['nom'] . '</option>';
                                        }
                                      endforeach; ?>
                                    </select>
                                                                        
                                                                    </div>
                                                                    <button type="submit" name="edit"
                                                                        value="<?= $Logement['idL']; ?>"
                                                                        class="login-btn mb-25">Enregister</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        

                                                    </div>
                                                </div>
                                               
                                            </div>
                                           
                                            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#supprimer<?= $Logement['idL']; ?>">
    <i class="fa fa-trash"></i>
</button>
<div class="modal login-modal" id="supprimer<?= $Logement['idL']; ?>" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
                                                     <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                                                     <div class="modal-header">
                                <img src="assets/img/avion1.jpg" alt>
                                </div>
            <div class="modal-body">
                <div class="login-registration-form">
                    <div class="form-title">
                        <h2>Supprimer un Logement</h2>
                    </div>
                    <form method="post">
                        <div class="form-inner mb-20">
                            <p>Voulez-vous vraiment supprimer ce Logement?</p>
                        </div>
                        <button type="submit" value="<?= $Logement['idL']; ?>" name="Supprimer" class="login-btn mb-25">Oui</button>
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
    require_once('layouts/_footer2.php');
    $js = '';
    require_once('layouts/src.php');
    ?>
        <script>
      $(document).ready(function () {
        $('#search').keyup(function () {
          search_table($(this).val());
        });

        function search_table(value) {
          $('#tableLogements tbody tr').each(function () {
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-KyZXEAg3QhqLMpG8r+Knujsl5+n7es8+FRjKd4V8NGIhOixb6Q8v2ZB2tN8tPDIQ" crossorigin="anonymous"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


</body>

    </html>