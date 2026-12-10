<?php
session_start();
$title = 'bonjour';
$css = '';
require_once('layouts/_head.php');
?>

<body>
  <?php
  require_once("layouts/_loading.php");
  include("layouts/_popup.php");
  require_once("layouts/_header1.php");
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
   


<div class="error-section">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-6">
                <div class="error-wrapper">
                   <a href="customer-dashboard.php"><h1>Bienvenue sur <span>la plateforme du guide</span></h1></a>
                </div>
                <div class="error-wrapper">
                <a href=" index.php"><h1>Bienvenue sur  <span>l'interface client</span></h1>
                </div>
            </div>
        </div>
    </div>
</div>




  <?php
  require_once('layouts/_footer1.php');
  $js = '';
  require_once('layouts/src.php');

  ?>

  </html>