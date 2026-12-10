<?php
session_start();
$title = 'ajoter des Hotels';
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
       
        


   
  <div class="main-content">
    <div class="row">
      <div class="col-xl-12">
        <div class="main-content-title-profile mb-50">
          <div class="main-content-title">
            <h3>LISTE Des Hotels</h3>
            <a href="hotelsA.php" class="btn btn-outline-secondary">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                class="bi bi-arrow-counterclockwise" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2z"></path>
                <path
                  d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466">
                </path>
              </svg>
              <span class="visually-hidden">Mettre à jour la page hotelsA.php</span>
            </a>
          </div>
        </div>
        <div class="recent-listing-area">
          <div class="title-and-tab">
            <?php
if (isset($_POST['ajouter'])):
              $result = $HotelController->ajouterAllHotels($_POST['nom'], $_POST['adress'], $_POST['description'], $_POST['tel'], $_POST['fax'], $_POST['email'], $_POST['image']);
              if ($result) {
                echo '<div style="color: green;">hotel ajouter</div>';
              } else {
                echo '<div style="color: red;">échec</div>';
              }
            endif;
            if (isset($_POST['edit'])):
              $result = $HotelController->ModiffierHotel($_POST['nom'], $_POST['adress'], $_POST['description'], $_POST['tel'], $_POST['fax'], $_POST['email'], $_POST['image'], $_POST['edit']);
              if ($result) {
                echo '<div style="color: green;">hotel modifier</div>';
              } else {
                echo '<div style="color: red;">échec</div>';
              }
            endif;
            if (isset($_POST['Supprimer'])):
              $result = $HotelController->deleteHotels($_POST['Supprimer']);
              if ($result) {
                echo '<div style="color: green;">hotel supprimer</div>';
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
                        <h2>Ajouter hotel</h2>
                      </div>
                      <form method="post">
                        <div class="form-inner mb-20">
                          <input name="nom" type="text" placeholder="nom"class="form-control mb-3"required>
                          <input name="adress" type="text" placeholder="adresse"class="form-control mb-3"required>
                          <textarea name="description" type="text" placeholder="description"class="form-control mb-3"required></textarea>
                          <input name="tel" type="number" placeholder="tel"class="form-control mb-3"required>
                          <input name="fax" type="number" placeholder="fax"class="form-control mb-3"required>
                          <input name="email" type="email" placeholder="email"class="form-control mb-3"required>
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
          </div>
          <div class="recent-listing-table">
            <table id="tableHotels" class="eg-table2">
              <thead>
                <tr>
                  <th>Image</th>
                  <th>Nom</th>
                  <th>Adresse</th>
                  <th>Téléphone</th>
                  <th>Email</th>
                  <th>les chambres</th>
                  <th>les logements</th>
 <th><i class="fa fa-cog"></i></th>
                </tr>
              </thead>
              <tbody>
                <?php
                $all = $HotelController->getAllHotels();
                foreach ($all as $i => $hotel):
                  ?>

                  <tr id="tableHotelsRows">
                    <th><img width=100 src="assets/img/hotel/<?= $hotel['image']; ?>" alt></th>
                    <th>
                      <?= $hotel['nom']; ?>
                    </th>

                    <th>
                      <?= substr($hotel['adress'], 0, 10) . '...'; ?>
                    </th>
                    <th>
                      <?= $hotel['tel']; ?>
                    </th>

                    <th>
                      <?= $hotel['email']; ?>
                    </th>
                    <th>
                    <select name="Chambre">
    <option value="">Sélectionnez une Chambre</option>
    <?php
    $Chambres = $HotelController->getAllRoomsInHotel($hotel['idH']);

    if ($Chambres !== false) {
        foreach ($Chambres as $Chambre) {
            // Obtenez la description de la chambre à partir de son ID
            $ChambreDetails = $ChambreController->getChambreById($Chambre['idCh']);
            if ($ChambreDetails !== false) {
                echo '<option value="' . $ChambreDetails['idCh'] . '">'.'num du chambre ' . $ChambreDetails['num'] .' par : '. $ChambreDetails['prix'] . '</option>';
            }
        }
    }
    ?>
</select>

</th> 
<th>
<select name="Logement">
    <option value="">Sélectionnez une Logement</option>
    <?php
    $Logements = $HotelController->getAllLogementInHotel($hotel['idH']);

    if ($Logements !== false) {
        foreach ($Logements as $Logement) {
            // Obtenez la description de la Logement à partir de son ID
            $LogementDetails = $LogementController->getLogementById($Logement['idL']);
            if ($LogementDetails !== false) {
                echo '<option value="' . $LogementDetails['idL'] . '">' . $LogementDetails['nom'] .' par : '. $LogementDetails['prix'] . '</option>';
            }
        }
    }
    ?>
</select>
</th>
<th>
                      <button class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#afficher<?= $hotel['idH']; ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                          class="bi bi-file-text" viewBox="0 0 16 16">
                          <path
                            d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5M5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1z" />
                          <path
                            d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1" />
                        </svg>
                      </button>
                      <div class="modal login-modal" id="afficher<?= $hotel['idH']; ?>" data-bs-keyboard="false"
                        tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                            <div class="modal-header">
                              <img src="assets/img/hotel/<?= $hotel['image']; ?>" alt>
                            </div>
                            <div class="modal-body">
                              <div class="login-registration-form">
                                <div class="form-title">
                                  <h2> un hotel
                                    <?= $hotel['nom']; ?>
                                  </h2>
                                </div>
                                <form method="post">
                                  <div class="form-inner mb-20">
                                    <p>idH :
                                      <?= $hotel['idH']; ?>
                                    </p>
                                    <p> un adresse :
                                      <?= $hotel['adress']; ?>
                                    </p>
                                    <p> la description :
                                      <?= $hotel['descript']; ?>
                                    </p>
                                    <p>tel :
                                      <?= $hotel['tel']; ?>
                                    </p>
                                    <p>fax :
                                      <?= $hotel['fax']; ?>
                                    </p>
                                    <p>email :
                                      <?= $hotel['email']; ?>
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
                        data-bs-target="#modifier<?= $hotel['idH']; ?>"><i class="fa fa-pen"></i></button>
                      <div class="modal login-modal" id="modifier<?= $hotel['idH']; ?>" data-bs-keyboard="false"
                        tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                            <div class="modal-header">
                              <img src="assets/img/hotel/<?= $hotel['image']; ?>" alt>
                            </div>
                            <div class="modal-body">
                              <div class="login-registration-form">
                                <div class="form-title">
                                  <h2>Modifier hotel (
                                    <?= $hotel['nom']; ?>)
                                  </h2>
                                </div>
                                <form method="post">
                                  <div class="form-inner mb-20">
                                    <input name="nom" type="text" value="<?= $hotel['nom']; ?>"class="form-control mb-3"required>
                                    <input name="adress" type="text" value="<?= $hotel['adress']; ?>"class="form-control mb-3"required>
                                    <textarea name="description"
                                      value="<?= $hotel['descript']; ?>"class="form-control mb-3"required><?= $hotel['descript']; ?></textarea>
                                    <input name="tel" type="text" value="<?= $hotel['tel']; ?>"class="form-control mb-3"required>
                                    <input name="fax" type="text" value="<?= $hotel['fax']; ?>"class="form-control mb-3"required>
                                    <input name="email" type="text" value="<?= $hotel['email']; ?>"class="form-control mb-3"required>
                                   <label for="avatar" class="form-label">image</label>
                                    <input name="image" type="file" value="<?= $hotel['image']; ?>"class="form-control mb-3"required>
                                  </div>
                                  <button type="submit" name="edit" value="<?= $hotel['idH']; ?>"
                                    class="login-btn mb-25">Enregister</button>
                                </form>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <button class="btn btn-danger" data-bs-toggle="modal"
                        data-bs-target="#supprimer<?= $hotel['idH']; ?>"><i class="fa fa-trash"></i></button>
                      <div class="modal login-modal" id="supprimer<?= $hotel['idH']; ?>" data-bs-keyboard="false"
                        tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                            <div class="modal-header">
                              <img src="assets/img/hotel/<?= $hotel['image']; ?>" alt>
                            </div>
                            <div class="modal-body">
                              <div class="login-registration-form">
                                <div class="form-title">
                                  <h2>Supprimer un hotel</h2>
                                </div>
                                <form method="post">
                                  <div class="form-inner mb-20">
                                    <p>Voulmez vous vraiment supprimer cet hotel?</p>
                                  </div>
                                  <button type="submit" value="<?= $hotel['idH']; ?>" name="Supprimer"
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
            <div id="paginationHotel" class="pagination-area">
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
        $('#tableHotels tbody tr').each(function () {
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