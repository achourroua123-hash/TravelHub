<?php
session_start();
$title = 'avions';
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

   
  <style>
    .container {
      display: flex;
      /* Utilisation de flexbox pour centrer */
      justify-content: center;
      /* Centrage horizontal */
      align-items: center;
      /* Centrage vertical */
      height: 100vh;
      /* Hauteur de la vue du port */
    }
  </style>
  <style>
    /* Augmenter la taille du tableau */
    .eg-table2 th,
    .eg-table2 td {
      padding: 15px;
      /* Ajoutez plus de rembourrage pour augmenter la taille des cellules */
      font-size: 16px;
      /* Augmentez la taille de la police */
    }

    /* Augmenter la largeur de la colonne de l'image */
    .eg-table2 th:first-child,
    .eg-table2 td:first-child {
      width: 150px;
      /* Définissez la largeur de la colonne de l'image */
    }
  </style>

  <div class="main-content">
    <div class="row">
      <div class="col-xl-12">
        <div class="main-content-title-profile mb-50">
          <div class="main-content-title">
            <h3>LISTE Des Avions</h3>

            <a href="avionA.php" class="btn btn-outline-secondary">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                class="bi bi-arrow-counterclockwise" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2z"></path>
                <path
                  d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466">
                </path>
              </svg>
              <span class="visually-hidden">Mettre à jour la page avionA.php</span>
            </a>
          </div>
        </div>
        <div class="recent-listing-area">
          <div class="title-and-tab">
            <?php
            if (isset($_POST['ajouter'])):

              $result = $AvionController->ajouterAvion($_POST['nom'], $_POST['aeroport'], $_POST['destination'], $_POST['image']);
              if ($result) {
                echo '<div style="color: green;">avion ajoutée avec succès.</div>';
            } else {
                echo '<div style="color: red;">Échec de avion.</div>';
        }
            endif;
            if (isset($_POST['edit'])):
              $result = $AvionController->ModifierAvion($_POST['nom'], $_POST['aeroport'], $_POST['destination'], $_POST['image'], $_POST['edit']);
              if ($result) {
                echo '<div style="color: green;">avion ajoutée avec succès.</div>';
            } else {
                echo '<div style="color: red;">Échec avions.</div>';
        }
            endif;
            if (isset($_POST['Supprimer'])):
              $result = $AvionController->supprimerAvion($_POST['Supprimer']);
              if ($result) {
                echo '<div style="color: green;">avion supprimer.</div>';
            } else {
                echo '<div style="color: red;">Échec .</div>';
        }
            endif;
            ?>
            <button type="button" class="btn btn-outline-success" data-bs-toggle="modal"
              data-bs-target="#ajouter">Ajouter</button>

            <div class="modal login-modal" id="ajouter" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                  <div class="modal-header">
                    <img src="assets/img/accueil6.jpg" alt>
                  </div>
                  <div class="modal-body">
                    <div class="login-registration-form">
                      <div class="form-title">
                        <h2>Ajouter Avion</h2>
                      </div>
                      <form method="post">
                        <div class="form-inner mb-20">
                          <input name="nom" type="text" placeholder="nom"class="form-control mb-3"required>
                          <input name="aeroport" type="text" placeholder="aeroport"class="form-control mb-3"required>
                          <textarea name="destination" type="text" placeholder="destination"class="form-control mb-3"required></textarea>
                          <label for="avatar" class="form-label">image</label>
                          <input name="image" type="file" placeholder="image"class="form-control mb-3"required>
                        </div>
                        <button type="submit" name="ajouter" class="login-btn mb-25">Ajouter</button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <label>
              <h3>recherche</h3>
            </label><input type="text" id="search" placeholder="recherche..." class="form-control">
            <!-- Tableau des avions -->
          </div>
          <div class="recent-listing-table">
            <table id="tableAvions" class="eg-table2">
              <thead>
                <tr>
                  <th>Image</th>
                  <th>Numéro du Avion</th>
                  <th>nom</th>
                  <th>aeroport</th>
                  <th>destination</th>
                  <th><i class="fa fa-cog"></i></th>
                </tr>
              </thead>
              <tbody>
                <?php

                $alll = $AvionController->getAllAvions();
                foreach ($alll as $i => $Avion):
                  ?>
                  <tr id="tableAvionsRows">

                    <th><img width=100 src="assets/img/avion/<?= $Avion['image']; ?>" alt></th>
                    <th>
                      <?= $Avion['idA']; ?>
                    </th>
                    <th>
                      <?= $Avion['nom']; ?>
                    </th>
                    <th>
                      <?= $Avion['aeroport']; ?>
                    </th>
                    <th>
                      <?= $Avion['destination']; ?>
                    </th>
                    <th>

                      <button class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#afficher<?= $Avion['idA']; ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                          class="bi bi-file-text" viewBox="0 0 16 16">
                          <path
                            d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5M5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1z" />
                          <path
                            d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1" />
                        </svg>
                      </button>
                      <div class="modal login-modal" id="afficher<?= $Avion['idA']; ?>" data-bs-keyboard="false"
                        tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                            <div class="modal-header">
                              <img src="assets/img/avion/<?= $Avion['image']; ?>" alt>
                            </div>
                            <div class="modal-body">
                              <div class="login-registration-form">
                                <div class="form-title">
                                  <h2> un avion
                                    <?= $Avion['nom']; ?>
                                  </h2>
                                </div>
                                <form method="post">
                                  <div class="form-inner mb-20">
                                    <p>idA :
                                      <?= $Avion['idA']; ?>
                                    </p>
                                    <p> un nom :
                                      <?= $Avion['nom']; ?>
                                    </p>
                                    <p> la aeroport :
                                      <?= $Avion['aeroport']; ?>
                                    </p>
                                    <p>destination :
                                      <?= $Avion['destination']; ?>
                                    </p>
                                    <p>les vols :
<?php
$avionId = $Avion['idA']; // Remplacez $Avion['idA'] par l'ID de l'avion dont vous voulez récupérer les vols
$vols = $VolController->getAllVolByIdAvion($avionId);

// Maintenant, $vols contient tous les vols associés à l'avion spécifié
foreach ($vols as $vol) :
    echo "ID Vol: " . $vol["idV"] . " : <br>";
    echo "  - Départ: " . $vol["depart"] . " : " . $vol["dateD"] .  "<br>";
    echo "  - Destination: " . $vol["destination"] . " : " . $vol["dateA"] .  "<br>";
endforeach;
?>

                                    </p>
                                    

                                  </div>
                                  <button type="button" class="login-btn mb-25" data-bs-dismiss="modal">fermer</button>

                                </form>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>

                      <button class="btn btn-warning" data-bs-toggle="modal"
                        data-bs-target="#modifier<?= $Avion['idA']; ?>"><i class="fa fa-pen"></i></button>
                      <div class="modal login-modal" id="modifier<?= $Avion['idA']; ?>" data-bs-keyboard="false"
                        tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                            <div class="modal-header">
                              <img src="assets/img/avion/<?= $Avion['image']; ?>" alt>
                            </div>
                            <div class="modal-body">
                              <div class="login-registration-form">
                                <div class="form-title">
                                  <h2>Modifier Avion du Numéro( <?= $Avion['idA']; ?>)
                                  </h2>
                                </div>
                                <form method="post">
                                  <div class="form-inner mb-20">
                                    <input name="nom" type="text" value="<?= $Avion['nom']; ?>"class="form-control mb-3"required>
                                    <input name="aeroport" type="text" value="<?= $Avion['aeroport']; ?>"class="form-control mb-3"required>
                                    <textarea name="destination"
                                      value="<?= $Avion['destination']; ?>"class="form-control mb-3"required><?= $Avion['destination']; ?></textarea>
                                      <label for="avatar" class="form-label">image</label>
                                      <input name="image" type="file" value="<?= $Avion['image']; ?>"class="form-control mb-3"required>
                                  </div>
                                  <button type="submit" name="edit" value="<?= $Avion['idA']; ?>"
                                    class="login-btn mb-25">Enregistrer</button>
                                </form>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <button class="btn btn-danger" data-bs-toggle="modal"
                        data-bs-target="#supprimer<?= $Avion['idA']; ?>"><i class="fa fa-trash"></i></button>
                      <div class="modal login-modal" id="supprimer<?= $Avion['idA']; ?>" data-bs-keyboard="false"
                        tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                            <div class="modal-header">
                              <img src="assets/img/avion/<?= $Avion['image'] ?>" alt>
                            </div>
                            <div class="modal-body">
                              <div class="login-registration-form">
                                <div class="form-title">
                                  <h2>Supprimer un Avion</h2>
                                </div>
                                <form method="post">
                                  <div class="form-inner mb-20">
                                    <p>Voulmez vous vraiment supprimer cet item ?</p>
                                  </div>
                                  <button type="submit" value="<?= $Avion['idA']; ?>" name="Supprimer"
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
                    <svg xmlns="http://www.w3.org/2000/svg" width="7" height="14" viewBox="0 0 7 14">
                      <path d="M0 7.00008L7 0L2.54545 7.00008L7 14L0 7.00008Z"></path>
                    </svg>
                    Précédent
                  </a>
                </li>
                <li>
                  <a href="#">
                  Suivant
                    <svg xmlns="http://www.w3.org/2000/svg" width="7" height="14" viewBox="0 0 7 14" fill="none">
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
        $('#tableAvions tbody tr').each(function () {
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