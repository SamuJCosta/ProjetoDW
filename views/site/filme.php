<?php

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'About';
$movie = isset($this->params['movie']) ? $this->params['movie'] : '';
$atores = isset($this->params['atores']) ? $this->params['atores'] : '';
$session = isset($this->params['session']) ? $this->params['session'] : '';
?>
    <div class="filme">
        <div class="overlap-group-wrapper">
          <div class="overlap-group-<?= $movie[0]['class'] ?>">
  <header class="header">
    <div class="navbar">
      <div class="logo">
        <a href="index.html">
          <img class="logoimg" src="../images/Filme/logomovie.png" />
          <div class="desclogo">MovieVerse</div>
        </a>
      </div>
      <div class="search">
        <input type="text" id="searchtext" name="O que quer ver?" placeholder="O que quer ver?" class="searchtext" />
        <img class="searchimg" src="../images/Filme/Iconsearch.png" />
      </div>
      <?php if ( !$session ): ?>
      <a href=<?= Url::to(['site/login'])  ?>>
              <div class="signin">
                <div class="descsignin">Sign in</div> 
              </div>
              </a>
            <?php endif ?>
            <?php if ( $session): ?>
              <a href=<?= Url::to(['site/logout'])  ?>>
              <div class="signin">
                <div class="descsignin">Log out</div> 
              </div>
              </a>
        <?php endif ?>
      <div class="sidebarcircle"><img class="sidebar" src="../images/Filme/sidebar.png" /></div>
    </a>
    </div>
  </header>
  <main>
    <div class="main">
      <div class="descricao">
        <p class="descfilme"><?= $movie[0]['nome'] ?></p>
        <div class="ratingIMDB">
          <div class="IMDB">
            <img class="imageimdb" src="../images/Filme/imdb.png" />
            <div class="avaliacao"><?= $movie[0]['rating'] ?></div>
          </div>
          <div class="tomate">
            <img class="tomateimg" src="../images/Filme/tomate.png" />
            <div class="avaliacao"><?= $movie[0]['rating2'] ?></div>
          </div>
        </div>
        <div class="infofilme"><?= $movie[0]['duracao'] ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?= $movie[0]['ano'] ?></div>
        <p class="sinopse">
            <?= $movie[0]['descricao'] ?>
        </p>
        <p class="informacoes">
          <span class="span"
            ><?= $movie[0]['tipo'] ?><br />País: United States<br />Diretor: <?= $movie[0]['diretor'] ?><br />Atores:
            <?= $movie[0]['atores'] ?></span>
        </p>
      </div>
      <a href=<?= $movie[0]['trailer'] ?> target="_blank" rel="noopener noreferrer">
        <div class="botao">
          <img class="botaoplay" src="../images/Filme/youtube-logo.png"/>
          <div class="ver-trailer">VER TRAILER</div>
        </div></a>
        <?php if ( $session): ?>
        <a href=<?= Url::to(['site/checkout/', 'id' => $movie[0]['idfilmes']]) ?>>
        <div class="comprar"><div class="infocompra">COMPRAR FILME</div></div>
        <div class="alugar"><div class="infocompra">ALUGAR FILME</div></div>
        </a>
        <?php endif ?>
        <div class="atoresrelevantes">
          <div class="tituloatores"><div class="descatoresrelevantes">Atores Relevantes</div></div>
          <div class="listaatores">
            <?php foreach ($atores as $ator): ?>
                <a href=<?= $ator['link'] ?> target="_blank" rel="noopener noreferrer">
                <div class="atores">
                    <div class="ator1"><?= $ator['nome'] ?></div>
                    <img class="atoresimg" src=<?= $ator['foto'] ?> /></div></a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
  </main>
  <footer class="footer">
    <div class="social">
      <a href="https://www.facebook.com" target="_blank" rel="noopener noreferrer">
        <img class="socialimg" src="../images/Filme/facebook.png"/>
      </a>
      <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer">
        <img class="socialimg" src="../images/Filme/instagram.png"/>
      </a>
      <a href="https://www.twitter.com" target="_blank" rel="noopener noreferrer">
        <img class="socialimg" src="../images/Filme/twitter.png"/>
      </a>
      <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer">
        <img class="socialimg" src="../images/Filme/youtube.png"/>
      </a>
    </div>
    <div class="links">
      <div class="cpf">Condições de Uso</div>
      <div class="cpf">Privacidade e Política</div>
      <div class="cpf">FAQS</div>
    </div>
    <p class="autores">© 2023 BRUNO, SAMUEL, ZÉ</p>
  </footer>
  <!-- Bootstrap JavaScript Libraries -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"
    integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous">
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.min.js"
    integrity="sha384-7VPbUDkoPSGFnVtYi0QogXtr74QeVeeIs99Qfg5YCF+TidwNdjvaKZX19NZ/e6oz" crossorigin="anonymous">
  </script>
