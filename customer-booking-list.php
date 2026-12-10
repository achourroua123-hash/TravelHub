<?php
session_start();
$title = 'Liste de vos réservations';
$css = '<link rel="stylesheet" href="assets/css/dashboard.css">';
require_once ('layouts/_head.php');
?>
<body class="tt-magic-cursor style-2">
  <?php
  require_once ("layouts/_loading.php");
  require_once ("layouts/_header2.php");
  include ("layouts/sidebarGuide.php");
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

  <?php 
  if(isset($_SESSION["user"]) && isset($_SESSION["user"]["nom"])){
    $ID = $_SESSION["user"]["idU"];
  ?>
    <div class="main-content">
      <div class="row">
        <div class="col-xl-12">
          <div class="main-content-title-profile mb-50">
            <div class="main-content-title">
              <h3>Liste Des Tours de <?= htmlspecialchars($_SESSION["user"]["nom"]); ?></h3>
              <a href="customer-booking-list.php" class="btn btn-outline-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                  class="bi bi-arrow-counterclockwise" viewBox="0 0 16 16">
                  <path fill-rule="evenodd" d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2z"></path>
                  <path d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466"></path>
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
              if (isset($_POST['Supprimer'])):
                $result = $TourController->deleteTours($_POST['Supprimer']);
                if ($result) {
                  echo 'Tour supprimé';
                } else {
                  echo 'Échec';
                }
              endif;
              ?>
              <label>
                <h3>Recherche</h3>
              </label>
              <input type="text" id="search" placeholder="Recherche..." class="form-control">
            </div>
            <div class="recent-listing-table">
              <table id="tableTours" class="eg-table2">
                <thead>
                  <tr>
                    <th>Image</th>
                    <th>Destination</th>
                    <th>Date du rendez-vous</th>
                    <th>Prix</th>
                    <th><i class="fa fa-cog"></i></th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if (isset($_SESSION['user'])) {
                    $user = $_SESSION['user'];
                    $all = $TourController->getAllTourGuide($user['idU']);

                    foreach ($all as $i => $Tour):
                  ?>
                    <tr id="tableToursRows">
                      <th><img width="100" src="assets/img/tour/<?= htmlspecialchars($Tour['image']); ?>" alt=""></th>
                      <th><?= htmlspecialchars($Tour['destination']); ?></th>
                      <th><?= htmlspecialchars($Tour['daterdv']); ?></th>
                      <th><?= htmlspecialchars($Tour['prix']); ?></th>
                      <th>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#afficher<?= $Tour['idT']; ?>">
                          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-file-text" viewBox="0 0 16 16">
                            <path d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5M5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1z"></path>
                            <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1z"></path>
                          </svg>
                        </button>
                        <div class="modal login-modal" id="afficher<?= $Tour['idT']; ?>" data-bs-keyboard="false"
                          tabindex="-1" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                              <div class="modal-close-btn" data-bs-dismiss="modal"></div>
                              <div class="modal-header">
                                <img src="assets/img/tour/<?= htmlspecialchars($Tour['image']); ?>" alt="">
                              </div>
                              <div class="modal-body">
                                <div class="login-registration-form">
                                  <div class="form-title">
                                    <h2>Un Tour "<?= htmlspecialchars($Tour['destination']); ?>"</h2>
                                  </div>
                                  <form method="post">
                                    <div class="form-inner mb-20">
                                      <p>Le tour numéro : <?= htmlspecialchars($Tour['idT']); ?></p>
                                      <p>Les tours qui arrivent :</p>
                                      <p>La description de ce tour : <?= htmlspecialchars($Tour['def']); ?></p>
                                    </div>
                                    <button type="button" class="login-btn mb-25" data-bs-dismiss="modal">Fermer</button>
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
                                <img src="assets/img/tour/<?= htmlspecialchars($Tour['image']); ?>" alt="<?= htmlspecialchars($Tour['destination']); ?>">
                              </div>
                              <div class="modal-body">
                                <div class="login-registration-form">
                                  <div class="form-title">
                                    <h2>Supprimer le Tour "<?= htmlspecialchars($Tour['destination']); ?>"</h2>
                                  </div>
                                  <form method="post">
                                    <div class="form-inner mb-20">
                                      <p>Voulez-vous vraiment supprimer ce tour?</p>
                                    </div>
                                    <button type="submit" value="<?= htmlspecialchars($Tour['idT']); ?>" name="Supprimer" class="login-btn mb-25">Oui</button>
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
                  }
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
  }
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
</body>
</html>
