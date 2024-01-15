<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception$exception */
$movie = isset($this->params['movie']) ? $this->params['movie'] : '';

use yii\helpers\Html;

?>
   <div class="carrinho">
        <div class="div">
          <a href=index.html>
  <header class="header">
    <img class="logomovieverse" src="../images/Carrinho/logomovie.png" />
    <div class="textlogo">MovieVerse</div>
  </header>
</a>
  <main>
    <div class="main">
      <div class="informacoes">
        <div class="infocarrinho">Carrinho de compras:</div>
        <div class="infopreco">Preço</div>
        <div class="infonome">Nome</div>
        <div class="infoartigo">Artigo</div>
      </div>
        <div class="filme">
          <img class="exemplo" src="../images/Carrinho/exemplo.png" />
          <p class="nomefilme"><?= $movie[0]['nome'] ?></p>
          <div class="tipodecompra">Compra/Aluguer</div>
          <div class="preco">12,99€</div>
        </div>
        <div  id="checkout" class="checkout">
          <div class="overlap-group"><div class="boxcheckout">FAZER CHECKOUT</div></div>
        </div>
        <img class="logo1movieverse" src="../images/Carrinho/logo1movie.png" />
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

    document.getElementById("checkout").onclick = function(){
            $.ajax({
                url: '<?= Yii::$app->urlManager->createUrl(['site/submitcheckout']) ?>',
                method: 'POST',
                data: { filme: <?= $movie[0]['idfilmes'] ?>},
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
