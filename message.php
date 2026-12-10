
<?php
session_start();
    $title = 'Messages';
    $css = '<link rel="stylesheet" href="assets/css/dashboard.css">';
    require_once ('layouts/_head.php');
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
            <h3>LISTE Des messages</h3>

            <a href="message.php" class="btn btn-outline-secondary">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                class="bi bi-arrow-counterclockwise" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2z"></path>
                <path
                  d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466">
                </path>
              </svg>
              <span class="visually-hidden">Mettre à jour la page message.php</span>
            </a>
          </div>
        </div>
        <div class="recent-listing-area">
          <div class="title-and-tab">
            <?php
             
             if(isset($_POST['envoyer'])) :


 $result = $MessageController->ajouterMsg($_POST['nom_prenom'], $_POST['telephone'], $_POST['adresse'],$_POST['email'],$_POST['message']);
 if ($result) {
   echo 'message ajouter';
 } else {
   echo 'échec';
 }
   endif;
   if (isset($_POST['id_message'])) {
    $id_message = $_POST['id_message'];
    $result = $MessageController->supprimerMessage($id_message);
    if ($result) {
        echo 'message supprimé';
    } else {
        echo 'échec';
    }
}
            ?>
           

            <label>
              <h3>recherche</h3>
            </label><input type="text" id="search" placeholder="recherche..." class="form-control">
          
          </div>
          <div class="recent-listing-table">
            <table id="tablemessages" class="eg-table2">
              <thead>
                <tr>
                   <th>Nom et prénom</th>
                <th>Adresse</th>
                <th>Téléphone</th>
                  <th>E-mail</th>
                  <th>Message</th>
                  <th><i class="fa fa-cog"></i></th>
                </tr>
              </thead>
              <tbody>
               
              <?php
$allMessages = $MessageController->getAllMessages();
foreach ($allMessages as $message):
?>
<tr id="tablemessagesRows">
    <th><?= $message['nom']; ?></th>
    
    <th><?= $message['adresse']; ?></th>
    <th><?= $message['tel']; ?></th>
    <th><?= $message['mail']; ?></th>
    <th><?= $message['msg']; ?></th>
 <th>

<button class="btn btn-primary" data-bs-toggle="modal"
  data-bs-target="#afficher<?= $message['idM']; ?>">
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
    class="bi bi-file-text" viewBox="0 0 16 16">
    <path
      d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5M5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1z" />
    <path
      d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1" />
  </svg>
</button>
<div class="modal login-modal" id="afficher<?= $message['idM']; ?>" data-bs-keyboard="false"
  tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
      <div class="modal-header">
       
      </div>
      <div class="modal-body">
        <div class="login-registration-form">
          <div class="form-title">
            <h2> un message du
              <?= $message['nom']; ?>
            </h2>
          </div>
          <form method="post">
            <div class="form-inner mb-20">
              <p>id du message :
                <?= $message['idM']; ?>
              </p>
              <p> l'adresse :
                <?= $message['adresse']; ?>
              </p>
              <p> e-mail :
                <?= $message['mail']; ?>
              </p>
              <p>Téléphone :
                <?= $message['tel']; ?>
              </p>
              <p>le message :
                <?= $message['msg']; ?>
              </p>
               

            </div>
            <button type="button" class="login-btn mb-25" data-bs-dismiss="modal">fermer</button>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<button class="btn btn-danger" data-bs-toggle="modal"
        data-bs-target="#Supprimer<?= $message['idM']; ?>"><i class="fa fa-trash"></i></button>
<div class="modal login-modal" id="Supprimer<?= $message['idM']; ?>" data-bs-keyboard="false"
     tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-close-btn" data-bs-dismiss="modal"></div>
            <div class="modal-header">
            </div>
            <div class="modal-body">
                <div class="login-registration-form">
                    <div class="form-title">
                        <h2>Supprimer un message</h2>
                    </div>
                    <form method="post">
                        <div class="form-inner mb-20">
                            <p>Voulez-vous vraiment supprimer cet item ?</p>
                        </div>
                        <input type="hidden" name="id_message" value="<?= $message['idM']; ?>">
                        <button type="submit" name="Supprimer" class="login-btn mb-25">Oui</button>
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
  require_once('layouts/_footer2.php');
$js='';
require_once('layouts/src.php');

?>

<script>
    $(document).ready(function () {
      $('#search').keyup(function () {
        search_table($(this).val());
      });

      function search_table(value) {
        $('#tablemessages tbody tr').each(function () {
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