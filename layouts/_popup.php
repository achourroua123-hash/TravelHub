<?php

if (isset($_POST['login'])) {
  $user = $_POST['user'];
  $mdp = $_POST['mdp'];
  
  // Appeler la méthode login pour vérifier les informations d'identification
  $user_data = $UsersController->login($user, $mdp);
  $_SESSION["user"] = $user_data;
  
  // Check if login is successful
  if ($user_data) {
      // Extract type and role from user data
      $type = $user_data['type'];
 
      
      if ($type == "admin") {
          // Authentification réussie en tant qu'administrateur, rediriger vers le tableau de bord admin
          header("Location: error.php");
          exit();
      } elseif ($type == "client") {
          // Authentification réussie en tant qu'utilisateur normal, rediriger vers la page d'accueil
          header("Location:errorC");
          exit();
      }elseif ($type == "guide") {
        // Authentification réussie en tant qu'utilisateur normal, rediriger vers la page d'accueil
        header("Location: errorG.php");
        exit();
    }
  } else {
      // Authentification échouée, afficher un message d'erreur
      echo '<div class="alert alert-danger" role="alert">Identifiants incorrects!</div>';
  }
}
if (isset($_POST['ajouter'])) {
  $result = $UsersController->addClient($_POST['nom'], $_POST['user'], $_POST['mdp'], 'client',  $_POST['avatar'], $_POST['Ntel'], $_POST['adress']);
  if ($result) {
    $user = $_POST['user'];
  $mdp = $_POST['mdp'];
    $user_data = $UsersController->login($user, $mdp);

  $_SESSION["user"] = $user_data;
      // Redirection automatique après l'ajout du client
      header("Location: index.php");
      exit();
  } else {
      echo '<div class="alert alert-danger" role="alert">Échec lors de l\'ajout du client.</div>';
  }
} 
if(isset($_SESSION["user"]) && isset($_SESSION["user"]["nom"])){
  $ID = $_SESSION["user"]["idU"];
  $CurrentUser = $UsersController->getUserById($_SESSION["user"]["idU"]) ;
?>

<div class="modal login-modal" id="user-login" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-close-btn" data-bs-dismiss="modal"></div>
            <div class="modal-header">
                <img src="assets/img/<?= $CurrentUser['avatar']; ?>" alt="">
            </div>
            <div class="modal-body">
                <div class="login-registration-form">
                    <div class="form-title">
                    <div class="login-message">
                        <h2>Bienvenue</h2>
                        
      <p><?= $CurrentUser['nom']; ?></p>
     </div>
                    </div>
                    <form method="post" action="logout.php">
    <div class="form-inner mb-20">
        <a href="index.php"></a>
        <div class="login-message">
            <?php if ($CurrentUser['type'] === 'client' ) {?>
                <a href="customer-dashboard-client.php"><strong style="color: #63ab45;">Tableau de bord et votre reservation</strong></a>
            <?php } else if ($CurrentUser['type'] === 'guide' ) {?>
                <a href="customer-dashboard.php"><strong style="color: #63ab45;">Tableau de bord  et votre tour</strong></a>
            <?php } else if ($CurrentUser['type'] === 'admin' ) {?>
                <a href="dashboard.php"><strong style="color: #63ab45;">Tableau de bord </strong></a>
            <?php } ?>
        </div>
    </div>
    <button type="submit" name="logout.php" class="login-btn mb-25">Déconnecter</button>
</form>

                </div>
            </div>
        </div>
    </div>
</div>
<?php
 }else{
?>
<div class="modal login-modal" id="user-login" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-close-btn" data-bs-dismiss="modal"></div>
            <div class="modal-header">
                <img src="assets/img/accueil6.jpg" alt="">
            </div>
            <div class="modal-body">
                <div class="login-registration-form">
                    <div class="form-title">
                        <h2>Connectez-vous pour continuer</h2>
                        <p>Entrez votre adresse e-mail et mot de passe pour vous connecter.</p>
                    </div>
                    <form method="post">
                        <div class="form-inner mb-20">
                            <input type="email" placeholder="Votre E-mail *" name="user"class="form-control mb-3"required>
                            <input type="password" placeholder="Votre mot de passe *" name="mdp"class="form-control mb-3"required>
                        </div>
                        <button type="submit"  name="login" class="login-btn mb-25">Se connecter</button>
                        <div class="divider">
                            <span>ou</span>
                        </div>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#creer" class="google-login-btn">Créer un compte</a>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal login-modal" id="creer" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-clode-btn" data-bs-dismiss="modal"></div>
      <div class="modal-header">
        <img src="assets/img/accueil6.jpg" alt>
      </div>
      <div class="modal-body">
        <div class="login-registration-form">
          <div class="form-title">
            <h2>Merci d'avoir choisi TravelHub</h2>
          </div>
          <form method="post">
            <div class="form-inner mb-20">
              <input name="nom" type="text" placeholder="Nom"class="form-control mb-3"required>
              <input name="user" type="text" placeholder="E-mail"class="form-control mb-3"required>
              <input name="mdp" type="password" placeholder="Mot de passe"class="form-control mb-3"required>
              <input name="adress" type="text" placeholder="Adresse"class="form-control mb-3"required>
              <input name="Ntel" type="text" placeholder="N° de téléphone"class="form-control mb-3"required>
              <label for="avatar" class="form-label">Avatar</label>
              <input name="avatar" type="file" placeholder="votre photo"class="form-control mb-3"required>
            </div>
            <button type="submit" name="ajouter" class="login-btn mb-25">Ajouter</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
 }?>