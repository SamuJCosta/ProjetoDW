<?php

/** @var yii\web\View $this */
$movies = isset($this->params['movies']) ? $this->params['movies'] : '';
use yii\bootstrap5\Html;
use yii\helpers\Url;
$this->title = 'My Yii Application';
?> 
    <main> 
    <div class="mostassisted">
      <div class="topicos">
        <div class="desctopicos">Mais Assistidos</div>
      </div>
      <div class="boxesportopicos">
        <?php foreach ($movies as $movie): ?>
        <div class="boxesmain">
          <a href=<?= Url::to(['site/filme/', 'id' => $movie['idfilmes']]) ?>>
          <div class=<?= $movie['class'] ?>></div>
          </a>
          <div class="caractfilmes"><?= $movie['pais'] ?></div>
          <div class="titulos"><?= $movie['nome'] ?></div>
          <div class="rating1">
            <div class="imdb1">
              <img class="imdbimg" src="images/Homepage/imdb.png"/>
              <div class="ratingmain"><?= $movie['rating'] ?></div>
            </div>
            <div class="tomate1">
              <img class="tomateimg" src="images/Homepage/tomate.png"/>
              <div class="ratingmain"><?= $movie['rating2'] ?></div>
            </div>
          </div>
          <div class="caractfilmes"><?= $movie['tipo'] ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="novosfilmes">
      <div class="topicos">
        <div class="desctopicos">Novos Filmes</div>
      </div>
      <div class="boxesportopicos">
      <?php foreach ($movies as $movie): ?>
        <div class="boxesmain">
        <a href=<?= Url::to(['site/filme/', 'id' => $movie['idfilmes']]) ?>>
          <div class=<?= $movie['class'] ?>></div>
          </a>
          <div class="caractfilmes"><?= $movie['pais'] ?></div>
          <div class="titulos"><?= $movie['nome'] ?></div>
          <div class="rating1">
            <div class="imdb1">
              <img class="imdbimg" src="images/Homepage/imdb.png"/>
              <div class="ratingmain"><?= $movie['rating'] ?></div>
            </div>
            <div class="tomate1">
              <img class="tomateimg" src="images/Homepage/tomate.png"/>
              <div class="ratingmain"><?= $movie['rating2'] ?></div>
            </div>
          </div>
          <div class="caractfilmes"><?= $movie['tipo'] ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <footer class="footer">
    <div class="social">
      <a href="https://www.facebook.com" target="_blank" rel="noopener noreferrer">
        <img class="socialimg" src="images/Homepage/facebook.png"/>
      </a>
      <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer">
        <img class="socialimg" src="images/Homepage/instagram.png"/>
      </a>
      <a href="https://www.twitter.com" target="_blank" rel="noopener noreferrer">
        <img class="socialimg" src="images/Homepage/twitter.png"/>
      </a>
      <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer">
        <img class="socialimg" src="images/Homepage/youtube.png"/>
      </a>
    </div>
    <div class="links">
      <div class="cpf">Condições de Uso</div>
      <div class="cpf">Privacidade e Política</div>
      <div class="cpf">FAQS</div>
    </div>
    <p class="autores">© 2023 BRUNO, SAMUEL, ZÉ</p>
  </footer>