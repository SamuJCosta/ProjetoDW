<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Login';
$this->params['breadcrumbs'][] = $this->title;
?>
 <div class="login">
    <div class="div">
      <a href=index.html>
  <header class="header">
    <div class="textlogo">MovieVerse</div>
    <img class="logomovieverse" src="../images/Login/logomovie.png"/>
  </header>
</a>
  <main>
    <div class="overlap">
      <div class="main">
        <div class="bem-vindo">
          <div class="descbemvindo">Bem-Vindo</div>
          <p class="desc1bemvindo">Estamos felizes por tê-lo de volta</p>
        </div>
        <div class="mail">
          <div class="box">
            <input type="text" id="email" name="Endereço de Email" placeholder="Endereço de Email" class="descmail"/>
            <img class="iconmail" src="../images/Login/mail.png" />
          </div>
        </div>
        <div class="password">
          <div class="box">
            <input type="text" id="password" name="Password" placeholder="Password" class="descpassword"/>
            <img class="iconlocker" src="../images/Login/cadeado.png"/>
          </div>
        </div>
        <div class="proximo">
          <div class="overlap-group">
            <div class="boxproximo"></div>
            <div id="submit_login" class="descproximo" >PRÓXIMO</div>
          </div>
        </div>
        <a  id = "forget" href=<?= Url::to(['site/recover']) ?>>
        <div class="descesqueceste">Esqueceste-te da palavra-passe?</div>
        </a>
        <a  id = "register" href=<?= Url::to(['site/register']) ?>>
        <div class="registar">
          <div  class="descregistar">Não tens Conta? Regista-te</div> 
        </div>
      </a>
        <img class="logo1movieverse" src="../images/Login/logo1movie.png"/>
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

    document.getElementById("submit_login").onclick = function(){
            console.log("joel"); 
            var email = document.getElementById("email").value;
            var password = document.getElementById("password").value;
            $.ajax({
                url: '<?= Yii::$app->urlManager->createUrl(['site/submitlogin']) ?>',
                method: 'POST',
                data: { email: email, password :password},
                success: function(response) {
                    // Handle the response, e.g., show success message or handle errors
                    console.log(response);
                },
                error: function(xhr, status, error) {
                    // Handle AJAX error
                    console.error('Error:', error);
                }
            });
    };
   
</script>
