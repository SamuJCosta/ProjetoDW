<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\ContactForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\captcha\Captcha;

?>
<div class="recupera">
    <div class="div">
      <a href=index.html>
  <header class="header">
    <div class="textlogo">MovieVerse</div>
    <img class="logomovieverse" src="../images/recupera/logomovie.png"/>
  </header>
</a>
  <main>
    <div class="overlap">
      <div class="main">
        <div class="recuperapass">
          <div class="descrecuperapass">Recupera a password</div>
        </div>
        <div class="mail">
          <div class="box">
            <input type="text" id="email" name="Endereço de Email" placeholder="Endereço de Email" class="descmail" />
            <img class="iconmail" src="../images/recupera/mail.png" />
          </div>
        </div>
        <div class="recuperar-password">
          <div id ="recover" class="overlap-group">
            <div class="boxrecuperar-password"></div>
            <div class="descrecuperar-password">RECUPERAR PASSWORD</div>
          </div>
        </div>
        <img class="logo1movieverse" src="../images/recupera/logo1movie.png"/>
      </div>
  </main>
  
  <!-- Bootstrap JavaScript Libraries -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"
    integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous">
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.min.js"
    integrity="sha384-7VPbUDkoPSGFnVtYi0QogXtr74QeVeeIs99Qfg5YCF+TidwNdjvaKZX19NZ/e6oz" crossorigin="anonymous">
  </script>

<script>

document.getElementById("recover").onclick = function(){
        var email = document.getElementById("email").value;
        window.alert("foi emviado um email de recuperação de password para "+ email ); 
        window.location.href = "../";
};

</script>