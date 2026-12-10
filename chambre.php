<?php
session_start();
$title = 'Chambre';
$css = '<link rel="stylesheet" href="assets/css/dashboard.css">';
require_once ('layouts/_head.php');
?>

<body class="tt-magic-cursor style-2">
  <?php
  require_once ("layouts/_loading.php");
    require_once ("layouts/_header2.php");
  require_once ("layouts/sidebar.php");
  if(isset($_SESSION["user"]) && isset($_SESSION["user"]["nom"])) {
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
          <h3>LISTE Des Chambres</h3>
          <a href="chambre.php" class="btn btn-outline-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-counterclockwise" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2z"></path>
                <path d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466"></path>
            </svg>
            <span class="visually-hidden">Mettre à jour la page chambre.php</span>
          </a>
        </div>
      </div>
      <div class="recent-listing-area">
        <div class="title-and-tab">
          <?php
          if(isset($_POST['ajouter'])) {
            if ($_POST['prix'] < 0) {
              echo '<div style="color: red;">Le prix doit être supérieur à zéro.</div>';
            } else {
              $result = $ChambreController->ajouterAllChambres($_POST['description'], $_POST['tel'], $_POST['nbPl'], $_POST['prix'], $_POST['idH'], $_POST['image'], $_POST['num']);
              echo $result ? '<div style="color: green;">Chambre ajoutée</div>' : '<div style="color: red;">Échec de l\'ajout</div>';
            }
          }

          if (isset($_POST['edit'])) {
            if ($_POST['prix'] < 0) {
              echo '<div style="color: red;">Le prix doit être supérieur à zéro.</div>';
            } else {
              $result = $ChambreController->Modifierchambre($_POST['description'], $_POST['tel'], $_POST['nbPl'], $_POST['prix'], $_POST['idH'], $_POST['image'], $_POST['num'], $_POST['edit']);
              echo $result ? '<div style="color: green;">Chambre modifiée</div>' : '<div style="color: red;">Échec de la modification</div>';
            }
          }

          if (isset($_POST['Supprimer'])) {
            $result = $ChambreController->deleteChambre($_POST['Supprimer']);
            echo $result ? '<div style="color: green;">Chambre supprimée</div>' : '<div style="color: red;">Échec de la suppression</div>';
          }
          ?>
          <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#ajouter">Ajouter</button>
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
                      <h2>Ajouter chambre</h2>
                    </div>
                    <form method="post">
                      <div class="form-inner mb-20">
                        <input name="num" type="number" placeholder="Numéro" class="form-control mb-3" required>
                        <textarea name="description" placeholder="Description" class="form-control mb-3" required></textarea>
                        <input name="tel" type="number" placeholder="Téléphone" class="form-control mb-3" required>
                        <input name="nbPl" type="number" placeholder="Nombre de places" class="form-control mb-3" required>
                        <input name="prix" type="number" placeholder="Prix" class="form-control mb-3" required>
                        <select name="idH" class="form-control mb-3" required>
                          <option value="">Nom de l'hôtel</option>
                          <?php
                          $hotels = $HotelController->getAllHotels(); 
                          foreach ($hotels as $hotel):
                            ?>
                            <option value="<?= $hotel['idH']; ?>"><?= $hotel['nom']; ?></option>
                          <?php endforeach; ?>
                        </select>
                        <label for="avatar" class="form-label">Image</label>
                        <input name="image" type="file" class="form-control mb-3" required>
                      </div>
                      <button type="submit" name="ajouter" class="login-btn mb-25">Ajouter</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <label>
            <h3>Recherche</h3>
          </label>
          <input type="text" id="search" placeholder="Recherche..." class="form-control">
        </div>
        <div class="recent-listing-table">
          <table id="tableChambres" class="eg-table2">
            <thead>
              <tr>
                <th>Image</th>
                <th>Numéro</th>
                <th>Description</th>
                <th>Téléphone</th>
                <th>Nombre de places</th>
                <th>Prix</th>
                <th>Nom de l'hôtel</th>
                <th><i class="fa fa-cog"></i></th>
              </tr>
            </thead>
            <tbody>
              <?php
              $allChambres = $ChambreController->getAllChambres();
              foreach ($allChambres as $chambre):
              ?>
                <tr id="tablechambresRows">
                  <td><img width=100 src="assets/img/chambre/<?= $chambre['image']; ?>" alt></td>
                  <td><?= $chambre['num']; ?></td>
                  <td><?= substr($chambre['description'], 0, 40) . '...'; ?></td>
                  <td><?= $chambre['tel']; ?></td>
                  <td><?= $chambre['nbPl']; ?></td>
                  <td><?= $chambre['prix']; ?></td>
                  <td><?= $ChambreController->getHotelNameForChambre($chambre['idCh']); ?></td>
                  <td>
                  <button class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#afficher<?= $chambre['idCh']; ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                          class="bi bi-file-text" viewBox="0 0 16 16">
                          <path
                            d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5M5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1z" />
                          <path
                            d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1" />
                        </svg>
                      </button>
                      <div class="modal login-modal" id="afficher<?= $chambre['idCh']; ?>" data-bs-keyboard="false"
                        tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                            <div class="modal-header">
                              <img src="assets/img/chambre/<?= $chambre['image']; ?>" alt>
                            </div>
                            <?php
                           $roomId = $chambre['idCh'];
                            $reservationDetails = $ChambreController->getReservationDetails($roomId);
                            ?>
                            <div class="modal-body">
                              <div class="login-registration-form">
                                <div class="form-title">
                                  <h2>Chambre
                                    <?= $chambre['idCh']; ?>
                                  </h2>
                                </div>
                                <form method="post">
                                  <div class="form-inner mb-20">
                                    <p>Chambre de l'hôtel :
                                    <?= $ChambreController-> getHotelNameForChambre($chambre['idCh']); ?>
                                    </p>
                                    <p>Description :
                                      <?= $chambre['description']; ?>
                                    </p>
                                    <p>Téléphone :
                                      <?= $chambre['tel']; ?>
                                    </p>
                                    <p>Nombre de lits :
                                      <?= $chambre['nbPl']; ?>
                                    </p>
                                    <p>Prix d'un jour :
                                      <?= $chambre['prix']; ?>
                                    </p>
                                    <?php if ($reservationDetails !== false){ ?>
                                      <p>Réservée :
                                        <?= $reservationDetails['idR']; ?>
                                      </p>
                                      <p>Date de début :
                                        <?= $reservationDetails['dateD']; ?>
                                      </p>
                                      <p>Date de fin :
                                        <?= $reservationDetails['dateF']; ?>
                                      </p>
                                      <p>id client :
                                        <?= $reservationDetails['idU']; ?>
                                      </p>
                                      
                                        
                                      <?php
$dateDebut = new DateTime($reservationDetails['dateD']);
$dateFin = new DateTime($reservationDetails['dateF']);
$diff = $dateFin->diff($dateDebut);
$nbJours = $diff->days;
$prixTotal = $nbJours * $chambre['prix'];
?>
<p>prix total: <?= $prixTotal; ?></p>
<?php } else{ ?>
                                      <p>Non réservée</p>
                                      <?php } ?>
                                  </div>
                                  <button type="button" class="login-btn mb-25" data-bs-dismiss="modal">fermer</button>                                </form>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <button class="btn btn-warning" data-bs-toggle="modal"
                        data-bs-target="#modifier<?= $chambre['idCh']; ?>"><i class="fa fa-pen"></i></button>
                      <div class="modal login-modal" id="modifier<?= $chambre['idCh']; ?>" data-bs-keyboard="false"
                        tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                            <div class="modal-header">
                              <img src="assets/img/chambre/<?= $chambre['image']; ?>" alt>
                            </div>
                            <div class="modal-body">
                              <div class="login-registration-form">
                                <div class="form-title">
                                  <h2>Modifier chambre  de hotel(
                                    <?= $ChambreController-> getHotelNameForChambre($chambre['idCh']); ?>)
                                  </h2>
                                </div>
                                <form method="post">
                                  <div class="form-inner mb-20">
                                  <input name="num" type="number" value="<?= $chambre['num']; ?>"class="form-control mb-3"required>
                                    <textarea name="description" type="text" value="<?= $chambre['description']; ?>"class="form-control mb-3"required></textarea>
                                    <input name="tel" type="number" value="<?= $chambre['tel']; ?>"class="form-control mb-3"required>
                                    <input name="nbPl" type="number" value="<?= $chambre['nbPl']; ?>"class="form-control mb-3"required>
                                    <input name="prix" type="number" value="<?= $chambre['prix']; ?>"class="form-control mb-3"required>
                                    <?php    if (isset($_POST['edit']))
            {if ($_POST['prix'] <0) {
              echo '<div style="color: red;">le prix doit etre superieur a zero.</div>';
          } else{
            $result = $ChambreController->Modifierchambre($_POST['description'], $_POST['tel'], $_POST['nbPl'], $_POST['prix'], $_POST['idH'], $_POST['image'], $_POST['num'], $_POST['edit']);
            if ($result) {
                echo '<div style="color: green;">chambre modifier</div>';
              } else {
                echo '<div style="color: red;">échec</div>';
              }
            }}?>
                                    <select id="idH" name="idH"class="form-control mb-3"required>
                                      <option value="">nom du Hotel</option>
                                      <?php
                                      $hotels = $HotelController->getAllHotels(); 
                                      foreach ($hotels as $hotel):
                                        if ($hotel['idH'] == $chambre['idH']) {
                                          echo '<option value="' . $hotel['idH'] . '" selected>' . $hotel['nom'] . '</option>';
                                        } else {
                                          echo '<option value="' . $hotel['idH'] . '">' . $hotel['nom'] . '</option>';
                                        }
                                      endforeach; ?>
                                    </select>
                                    <label for="avatar" class="form-label">image</label>
                                    <input name="image" type="file" value="<?= $chambre['image']; ?>"class="form-control mb-3"required>
                                  </div>
                                  <button type="submit" name="edit" value="<?= $chambre['idCh']; ?>"
                                    class="login-btn mb-25">Enregistrer</button>
                                </form>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <button class="btn btn-danger" data-bs-toggle="modal"
                        data-bs-target="#supprimer<?= $chambre['idCh']; ?>"><i class="fa fa-trash"></i></button>
                      <div class="modal login-modal" id="supprimer<?= $chambre['idCh']; ?>" data-bs-keyboard="false"
                        tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                            <div class="modal-header">
                              <img src="assets/img/chambre/<?= $chambre['image'] ?>" alt>
                            </div>
                            <div class="modal-body">
                              <div class="login-registration-form">
                                <div class="form-title">
                                  <h2>Supprimer un chambre</h2>
                                </div>
                                <form method="post">
                                  <div class="form-inner mb-20">
                                    <p>Voulmez vous vraiment supprimer cet item ?</p>
                                  </div>
                                  <button type="submit" value="<?= $chambre['idCh']; ?>" name="Supprimer"
                                    class="login-btn mb-25">Oui</button>

                                </form>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <script>
          document.getElementById("search").addEventListener("keyup", function() {
            var filter = this.value.toUpperCase();
            var rows = document.querySelectorAll("#tablechambresRows");
            rows.forEach(row => {
              var cells = row.getElementsByTagName("td");
              var found = false;
              for (var i = 0; i < cells.length - 1; i++) {
                if (cells[i].textContent.toUpperCase().includes(filter)) {
                  found = true;
                  break;
                }
              }
              row.style.display = found ? "" : "none";
            });
          });
          </script>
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
        $('#tableChambres tbody tr').each(function () {
          var found = false;
          $(this).find('th').each(function () {
            if ($(this).text().toLowerCase().indexOf(value.toLowerCase()) !== -1) {
              found = true;
              return false; 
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
