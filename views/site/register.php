<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\ContactForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\captcha\Captcha;

$this->title = 'Contact';
$this->params['breadcrumbs'][] = $this->title;
?>
   <div class="registo">
        <div class="div">
          <a href=index.html>
  <header class="header">
    <div class="textlogo">MovieVerse</div>
    <img class="logomovieverse" src="../images/Registo/logomovie.png" />
  </header>
</a>
  <main>
    <div class="overlap">
        <div class="main">
          <div class="criar-a-sua-conta">
            <div class="desccriarconta">Criar a sua conta</div>
            <p class="desc1">Está quase a poder desfrutar do melhor entretenimento que possas ter</p>
          </div>
          <form id="registo" method="post">
          <div class="primeiro-nome">
            <div class="box">
              <input type="text" id="nome" name="Primeiro Nome" placeholder="Primeiro Nome" class="descprimeironome" />
              <img class="iconuser" src="../images/Registo/pessoa.png" />
            </div>
          </div>
          <div class="ultimo-nome">
            <div class="box">
                    <input type="text" id="ultimo_nome" name="Ultimo Nome" placeholder="Ultimo Nome" class="descultimonome" />
                    <img class="iconuser" src="../images/Registo/pessoa.png" />
            </div>
        </div>        
          </div>
          <div class="email">
            <div class="boxemail">
                        <input type="text" id="email" name="Endereço de Email" placeholder="Endereço de Email" class="descemail" />
              <img class="iconuser" src="../images/Registo/mail.png" />
            </div>
          </div>
          <div class="password">
            <div class="box">
              <input type="text" id="password" name="Password" placeholder="Password" class="descpassword" />
              <img class="iconlocker" src="../images/Registo/cadeado.png" />
            </div>
          </div>
          <div class="confirmar-password">
            <div class="box">
              <input type="text" id="confirmarpassword" name="Confirmar Password" placeholder="Confirmar Password" class="descconfirmarpassword" />
              <img class="iconlocker" src="../images/Registo/cadeado.png" />
            </div>
          </div>
          <p class="termos">
            Ao clicar em Criar conta, confirma que tem 16 anos ou mais, concorda com os Termos de Utilização, e
            reconhece que leu a nossa Política de Privacidade.
          </p>
          <div id = "criar_conta" class="criar-conta">
            <div class="desc1criarconta">CRIAR CONTA</div></div>
          </div>
          <img class="logo1movieverse" src="../images/Registo/logo1movie.png" />
        </form>
        </div>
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
    console.log("dsadas"); 
    document.getElementById("criar_conta").onclick = function(){
            console.log("joessl"); 
            var email = document.getElementById("email").value;
            var password = document.getElementById("password").value;
            var nome = document.getElementById("nome").value;
            var nome_ultimo = document.getElementById("ultimo_nome").value;
            $.ajax({
                url: '<?= Yii::$app->urlManager->createUrl(['site/submitregisto']) ?>',
                method: 'POST',
                data: { email: email, password :password, nome: nome, nome_ultimo :nome_ultimo},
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
