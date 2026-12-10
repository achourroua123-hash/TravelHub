<?php
session_start();
$title = 'Les Réservations';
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
            <h3>LISTE Des Réservations</h3>
            <a href="reservation.php" class="btn btn-outline-secondary">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                class="bi bi-arrow-counterclockwise" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2z"></path>
                <path
                  d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466">
                </path>
              </svg>
              <span class="visually-hidden">Mettre à jour la page reservation.php</span>
            </a>
          </div>
        </div>
        <div class="recent-listing-area">
          <div class="title-and-tab">
            <?php
          
            
            if (isset($_POST['Supprimer'])):
              $result = $ReservationController->deleteResrvations($_POST['Supprimer']);
              if ($result) {
                echo 'Reservation supprimée';
              } else {
                echo 'échec';
              }
            endif;
            ?>
           
            <label>
              <h3>Recherche</h3>
            </label><input type="text" id="search" placeholder="Recherche..." class="form-control">
          </div>
          <!-- Tableau des réservations -->
          <div class="recent-listing-table">
            <table id="tableReservations" class="eg-table2">
              <thead>
                <tr>
                  
                  <th>nom Utilisateur</th>
                  <th>date du reservation</th>
                  <th>nom</th>
                  <th>Type du reservation</th>
                  <th>date d'epart</th>
                  <th>date d'arivée</th>
                  <th>prix total</th>
                  <th><i class="fa fa-cog"></i></th>
                </tr>
              </thead>
              <tbody>
                <?php
                $all = $ReservationController->getAllRrservations();
                foreach ($all as $i => $Reservation):
                  ?>
                  <tr id="tableReservationsRows">
                   
                    <td>
                      <?= $Reservation['nom_user']; ?>
                    </td>
                    <td>
                      <?= $Reservation['date']; ?>
                    </td>
                    <td>
                      <?= $Reservation['etat']; ?>
                    </td>
                    <td>
                      <?= $Reservation['type']; ?>
                    </td>
                    <td>
                      <?= $Reservation['dateD']; ?>
                    </td>
                    <td>
                      <?= $Reservation['dateF']; ?>
                    </td>
                    <td>
                      <?= $Reservation['prix']; ?>
                    </td>
                    <td>
                      <button class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#afficher<?= $Reservation['idR']; ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                          class="bi bi-file-text" viewBox="0 0 16 16">
                          <path
                            d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5M5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1z" />
                          <path
                            d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1" />
                        </svg>
                      </button>
                      <div class="modal login-modal" id="afficher<?= $Reservation['idR']; ?>" data-bs-keyboard="false"
                        tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                            <div class="modal-header">
                            </div>
                            <div class="modal-body">
                              <div class="login-registration-form">
                                <div class="form-title">
                                  <h2>Détails de la Réservation
                                    <?= $Reservation['idR']; ?>
                                  </h2>
                                </div>
                                <form method="post">
                                  <div class="form-inner mb-20">
                                    <p>ID Réservation :
                                      <?= $Reservation['idR']; ?>
                                    </p>
                                   <?php
                                    
      // Extract type and role from user data
      $type = $Reservation['type'];
 
      
      if ($type == "Tour") {?>
          
la tour : <?= $Reservation['etat']; ?> </br> id : <?= $Reservation['idfor']; ?> </br>
<?php
$tour = $TourController->getTourById($Reservation['idfor']);
            if ($tour !== false) {?>
le guide du cette tour:  <?= $tour['idU']; ?> </br>
le prix du tour par personne: <?= $tour['prix']; ?> </br>
nembre du personne du cette reservation:  <?= $Reservation['autre1']; ?> </br>
le prix totale du cette reservation : <?= $Reservation['prix']; ?>
   <?php }  } 
   elseif ($type == "Voiture") {?>
         la voiture:  <?= $Reservation['etat']; ?> </br> id : <?= $Reservation['idfor']; ?> </br>
         le prix par jour :<?= $Reservation['autre']; ?> </br>
         le nembre de jour du cette reserver: <?= $Reservation['autre1']; ?> </br>
         le prix total :<?= $Reservation['prix']; ?> </br>

     <?php }elseif ($type == "Vol") {
      $vol = $VolController->getVolById($Reservation['idfor']);
      if ($vol !== false) {?>
      la vol:  <?= $vol['depart']; ?> /<?= $vol['destination']; ?></br> id : <?= $Reservation['idfor']; ?> </br>
      <?php }
$class = $classevolController->getClasseById($Reservation['autre']);
            if ($class !== false) {?>
     la classe du cette vol :<?= $class['nom']; ?>  du prix:<?= $class['prix']; ?> </br>
      le nembre du personne dans cette reservation :<?= $Reservation['autre1']; ?> </br>
      le prix total :<?= $Reservation['prix']; ?> </br>


    <?php }} elseif ($type == "Chambre") {?>
         chambre du hotel :  <?= $Reservation['etat']; ?> </br> id : <?= $Reservation['idfor']; ?> </br>
         <?php
$chambre = $ChambreController->getChambreById($Reservation['autre']);
            if ($chambre !== false) {?>
         chambre numéro :  <?= $chambre['num']; ?>,   id : <?= $chambre['idCh']; ?> ,du prix: <?= $chambre['prix']; ?>  </br> 
         <?php }
$logement = $LogementController->getLogementById($Reservation['autre1']);
            if ($logement !== false) {?>
         le type du logement :<?= $logement['nom']; ?>  , id :<?= $Reservation['autre1']; ?> , id :<?= $logement['prix']; ?></br>
         le prix total: <?= $Reservation['prix']; ?> </br>
     <?php } }
  ?>
                                  </div>
                                  <button type="button" class="login-btn mb-25" data-bs-dismiss="modal">Fermer</button>
                                </form>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                     
                      <button class="btn btn-danger" data-bs-toggle="modal"
                        data-bs-target="#supprimer<?= $Reservation['idR']; ?>"><i class="fa fa-trash"></i></button>
                      <div class="modal login-modal" id="supprimer<?= $Reservation['idR']; ?>" data-bs-keyboard="false"
                        tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
                            <div class="modal-header">
                            </div>
                            <div class="modal-body">
                              <div class="login-registration-form">
                                <div class="form-title">
                                  <h2>Supprimer la Réservation</h2>
                                </div>
                                <form method="post">
                                  <div class="form-inner mb-20">
                                    <p>Voulez-vous vraiment supprimer cette réservation?</p>
                                  </div>
                                  <button type="submit" value="<?= $Reservation['idR']; ?>" name="Supprimer"
                                    class="login-btn mb-25">Oui</button>
                                </form>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </td>
                  </tr>
                  <?php
                endforeach;
                ?>
              </tbody>
            </table>
            <div id="paginationReservation" class="pagination-area">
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
  <!--pour le recherche-->
  <script>
    $(document).ready(function () {
      $('#search').keyup(function () {
        search_table($(this).val());
      });

      function search_table(value) {
        $('#tableReservations tbody tr').each(function () {
          var found = false;
          $(this).find('td').each(function () {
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
    function getIdsByType(type) {
      if (!type) {
        type = "";
      }
      $.ajax({
        url: 'getIdsByType.php', // Assurez-vous que le chemin vers le script est correct
        type: 'GET',
        data: {
          type: type
        },
        success: function (response) {
          // Mettre à jour les options du menu déroulant idforSelect
          $('#idforSelect').html(response); // Set the inner HTML of idforSelect with the response

        },
        error: function (xhr, status, error) {
          console.error('Erreur lors de la récupération des ID:', error);
        }
      });
    }
    // Écoute les changements de sélection du menu déroulant typeSelect
    $('#typeSelect').change(function () {
      var selectedType = $(this).val();
      getIdsByType(selectedType); // Appel de la fonction pour récupérer les ID correspondants
    });
    // Appel initial pour récupérer les ID correspondants au type sélectionné au chargement de la page
    $(document).ready(function () {
      var initialType = $('#typeSelect').val();
      getIdsByType(initialType); // Appel initial de la fonction
    });
  </script>


  <!--eni kdemetha par mon logique-->


</body>

</html>