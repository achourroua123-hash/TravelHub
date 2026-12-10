<?php
session_start();
$title = 'Tours';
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
  <div class="main-content">
    <div class="row">
      <div class="col-xl-12">
        <div class="main-content-title-profile mb-50">
          <div class="main-content-title">
            <h3>Liste Des Tours</h3>
            <a href="tourA.php" class="btn btn-outline-secondary">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                class="bi bi-arrow-counterclockwise" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2z"></path>
                <path
                  d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466">
                </path>
              </svg>
              <span class="visually-hidden">Mettre à jour la page tourA.php</span>
            </a>
          </div>
        </div>
        <div class="counter-area">
          <div class="row g-4 justify-content-center">
          </div>
        </div>
        <div class="recent-listing-area">
          <div class="title-and-tab">
            <?php
            if(isset($_POST['ajouter'])) {
              $dateD = $_POST['daterdv'];
              $destination = $_POST['destination'];
              $prix =$_POST['prix'];
              $idA = $_POST['idU'];
          if ($prix < 0) {
            echo '<div style="color: red;">Le prix doit être supérieur à zéro.</div>';
        } else { 
            $reservationExistD = $TourController->checkDestinationMatchesGuideAddress($idA, $destination);
        
            if ($reservationExistD) {
                $reservationExist = $TourController->checkReservationExistence($idA, $dateD);
                if ($reservationExist) {
                    echo '<div style="color: red;">Cette date du guide existe déjà.</div>';
                } else {
                    $result = $TourController->ajouterAllTours($_POST['destination'], $_POST['daterdv'], $_POST['prix'], $_POST['def'], $_POST['idU'], $_POST['image']);
                    if ($result) {
                        echo '<div style="color: green;">Tour ajouté avec succès.</div>';
                    } else {
                        echo '<div style="color: red;">Échec de la Tour.</div>';
                    }
                }
            } else {
                echo '<div style="color: red;">Le guide na pas la même adresse.</div>';
            }
        }
      } 
    if(isset($_POST['edit'])) {
      $dateD = $_POST['daterdv'];
      $destination = $_POST['destination'];
      $prix =$_POST['prix'];
      $idA = $_POST['idU'];
      if ($_POST['prix'] <0) {
        echo '<div style="color: red;">le prix doit etre superieur a zero.</div>';
    } else {
      $reservationExistD = $TourController->checkDestinationMatchesGuideAddress($idA, $destination);
        
      if ($reservationExistD) {
          $reservationExist = $TourController->checkReservationExistence($idA, $dateD);
          if ($reservationExist) {
              echo '<div style="color: red;">Cette date du guide existe déjà.</div>';
          } else {
            $result = $TourController->ModiffierTour($_POST['destination'], $_POST['daterdv'], $_POST['prix'],$_POST['def'], $_POST['idU'] ,$_POST['image'], $_POST['edit']);
            if ($result) {
                  echo '<div style="color: green;">Tour modifier avec succès.</div>';
              } else {
                  echo '<div style="color: red;">Échec de la Tour.</div>';
              }
          }
      } else {
          echo '<div style="color: red;">Le guide na pas la même adresse.</div>';
      }
      }}
            if (isset($_POST['Supprimer'])):
              $result = $TourController->deleteTours($_POST['Supprimer']);
              if ($result) {
                echo '<div style="color: green;">Tour supprimer</div>';
              } else {
                echo '<div style="color: red;">échec</div>';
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
                        <h2>Ajouter Tour</h2>
                      </div>
                      <form method="post">
                        <div class="form-inner mb-20">
                          <input name="destination" type="text" placeholder="destination"class="form-control mb-3"required>
                          <input name="daterdv" type="date" placeholder="daterdv"class="form-control mb-3"required>
                          <input name="prix" type="number" placeholder="prix"class="form-control mb-3"required>
                          <textarea name="def" type="text" placeholder="def"class="form-control mb-3"required></textarea>
                          <select name="idU"class="form-control mb-3"required>
                            <option value="">le guide</option>
                            <?php
                            $users = $UsersController->getAllUsersG(); // Supposons que vous avez une méthode getAllAvions dans AvionController
                            foreach ($users as $userss):
                              ?>
                              <option value="<?= $userss['idU']; ?>">
                                <?= $userss['nom']; ?>
                              </option>
                            <?php endforeach; ?>
                          </select>
                          <label for="avatar" class="form-label">image</label>
                          <input name="image" type="file" placeholder="image"class="form-control mb-3"required>
                        </div>
                        <?php
             if(isset($_POST['ajouter'])) {
              $dateD = $_POST['daterdv'];
              $destination = $_POST['destination'];
              $prix =$_POST['prix'];
              $idA = $_POST['idU'];
          if ($prix < 0) {
            echo '<div style="color: red;">Le prix doit être supérieur à zéro.</div>';
        } else { 
            $reservationExistD = $TourController->checkDestinationMatchesGuideAddress($idA, $destination);
        
            if ($reservationExistD) {
                $reservationExist = $TourController->checkReservationExistence($idA, $dateD);
                if ($reservationExist) {
                    echo '<div style="color: red;">Cette date du guide existe déjà.</div>';
                } else {
                    $result = $TourController->ajouterAllTours($_POST['destination'], $_POST['daterdv'], $_POST['prix'], $_POST['def'], $_POST['idU'], $_POST['image']);
                    if ($result) {
                        echo '<div style="color: green;">Tour ajouté avec succès.</div>';
                    } else {
                        echo '<div style="color: red;">Échec de la Tour.</div>';
                    }
                }
            } else {
                echo '<div style="color: red;">Le guide na pas la même adresse.</div>';
            }
        }
      }    ?>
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
            <!-- Tableau des hôtels -->
          </div>
          <div class="recent-listing-table">
            <table id="tableTours" class="eg-table2">
              <thead>
                <tr>
                  <th>Image</th>
                  <th>destination</th>
                  <th>date du rendez-vous</th>
                  <th>prix</th>
                  <th>nom du guide</th>
                  <th><i class="fa fa-cog"></i></th>
                </tr>
              </thead>
              <tbody>
                <?php
                $all = $TourController->getAllTours();
                foreach ($all as $i => $Tour):
                  ?>
                  <tr id="tableToursRows">
                    <th><img width=100 src="assets/img/tour/<?= $Tour['image']; ?>" alt></th>
                    <th>
                      <?= $Tour['destination']; ?>
                    </th>
                    
                    <th>
                      <?= $Tour['daterdv']; ?>
                    </th>
                    <th>
                      <?= $Tour['prix']; ?>
                    </th>
                    <th><?= $TourController-> getUserNameForTour($Tour['idT']); ?></th>

                    <th>
                      <button class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#afficher<?= $Tour['idT']; ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                          class="bi bi-file-text" viewBox="0 0 16 16">
                          <path
                            d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5M5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1z" />
                          <path
                            d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1" />
                        </svg>
                      </button>
                      <div class="modal login-modal" id="afficher<?= $Tour['idT']; ?>" data-bs-keyboard="false"
                        tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                            <div class="modal-header">
                              <img src="assets/img/tour/<?= $Tour['image']; ?>" alt>
                            </div>
                            <div class="modal-body">
                              <div class="login-registration-form">
                                <div class="form-title">
                                  <h2> un Tour "
                                    <?= $Tour['destination']; ?> "</h2>
                                  
                                  

                                </div>
                                <form method="post">
                                  <div class="form-inner mb-20">
                                  <p>le tour numéro :
                                    <?= $Tour['idT']; ?></p>
                                    <p>les Tours qui arrive :
                                    </p>
                                    <p>la description du cette tour :
                                    <?= $Tour['def']; ?></p>
                                  </div>
                                  <button type="button" class="login-btn mb-25"
                                                                        data-bs-dismiss="modal">fermer</button>                                </form>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modifier<?= $Tour['idT']; ?>">
  <i class="fa fa-pen"></i>
</button>
<div class="modal login-modal" id="modifier<?= $Tour['idT']; ?>" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-close-btn" data-bs-dismiss="modal"></div>
      <div class="modal-header">
        <img src="assets/img/tour/<?= $Tour['image']; ?>" alt="<?= $Tour['destination']; ?>">
      </div>
      <div class="modal-body">
        <div class="login-registration-form">
          <div class="form-title">
            <h2>Modifier Tour (<?= $Tour['destination']; ?>)</h2>
          </div>
          <form method="post">
            <div class="form-inner mb-20">
              <input name="destination" type="text" placeholder="Destination" value="<?= $Tour['destination']; ?>"class="form-control mb-3"required>
              <input name="daterdv" type="date" placeholder="Date de rendez-vous" value="<?= $Tour['daterdv']; ?>"class="form-control mb-3"required>
              <input name="prix" type="number" placeholder="Prix" value="<?= $Tour['prix']; ?>"class="form-control mb-3"required>
              <textarea name="def" placeholder="Définition"class="form-control mb-3"required><?= $Tour['def']; ?></textarea>
              <select id="idU" name="idU"class="form-control mb-3"required>
                <option value="">Nom du guide</option>
                <?php
                $users = $UsersController->getAllUsersG(); 
                foreach ($users as $user):
                  if ($user['idU'] == $Tour['idU']) {
                    echo '<option value="' . $user['idU'] . '" selected>' . $user['nom'] . '</option>';
                  } else {
                    echo '<option value="' . $user['idU'] . '">' . $user['nom'] . '</option>';
                  }
                endforeach;
                ?>
              </select>
              <label for="avatar" class="form-label">image</label>
              <input name="image" type="file" value="<?= $Tour['image']; ?>"class="form-control mb-3"required>
            <?php     
             if(isset($_POST['edit'])) {
      $dateD = $_POST['daterdv'];
      $destination = $_POST['destination'];
      $prix =$_POST['prix'];
      $idA = $_POST['idU'];
      if ($_POST['prix'] <0) {
        echo '<div style="color: red;">le prix doit etre superieur a zero.</div>';
    } else {
      $reservationExistD = $TourController->checkDestinationMatchesGuideAddress($idA, $destination);
        
      if ($reservationExistD) {
          $reservationExist = $TourController->checkReservationExistence($idA, $dateD);
          if ($reservationExist) {
              echo '<div style="color: red;">Cette date du guide existe déjà.</div>';
          } else {
            $result = $TourController->ModiffierTour($_POST['destination'], $_POST['daterdv'], $_POST['prix'],$_POST['def'], $_POST['idU'] ,$_POST['image'], $_POST['edit']);
            if ($result) {
                  echo '<div style="color: green;">Tour modifier avec succès.</div>';
              } else {
                  echo '<div style="color: red;">Échec de la Tour.</div>';
              }
          }
      } else {
          echo '<div style="color: red;">Le guide na pas la même adresse.</div>';
      }
      }}
      ?>        
            </div>
            <button type="submit" name="edit" value="<?= $Tour['idT']; ?>" class="login-btn mb-25">Enregistrer</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#supprimer<?= $Tour['idT']; ?>">
  <i class="fa fa-trash"></i>
</button>
<div class="modal login-modal" id="supprimer<?= $Tour['idT']; ?>" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-close-btn" data-bs-dismiss="modal"></div>
      <div class="modal-header">
        <img src="assets/img/tour/<?= $Tour['image']; ?>" alt="<?= $Tour['destination']; ?>">
      </div>
      <div class="modal-body">
        <div class="login-registration-form">
          <div class="form-title">
            <h2>Supprimer la Tour "<?= $Tour['destination']; ?>"</h2>
          </div>
          <form method="post">
            <div class="form-inner mb-20">
              <p>Voulez-vous vraiment supprimer cette Tour?</p>
            </div>
            <button type="submit" value="<?= $Tour['idT']; ?>" name="Supprimer" class="login-btn mb-25">Oui</button>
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
            <div id="paginationTour" class="pagination-area">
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
        $('#tableTours tbody tr').each(function () {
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
  <script>
    function validateForm() {
      var daterdv = document.getElementById("daterdv").value;
      var prix = document.getElementById("prix").value;
      var idU = document.getElementById("idU").value;
      // Vérifier si dateD est inférieure à dateA
      if (dateD >= dateA) {
        alert("La date de départ doit être antérieure à la date d'arrivée.");
        return false;
      }
      // Vérifier si le prix est positif
      if (prixTik <= 0) {
        alert("Le prix doit être un nombre positif.");
        return false;
      }
      // Vérifier si tous les vols pour le même avion ont le même prix
      var allVols = document.querySelectorAll("input[name='prixTik']");
      for (var i = 0; i < allVols.length; i++) {
        if (allVols[i].getAttribute("data-idA") === idA && allVols[i].value != prixTik) {
          alert("Tous les vols pour le même avion doivent avoir le même prix.");
          return false;
        }
      }
      return true;
    }
  </script>
</body>

</html>