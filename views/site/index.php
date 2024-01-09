<?php
use yii\helpers\Html;

/* @var $this yii\web\View */

$this->title = 'Homepage';
?>

<div class="homepage-desktop">
    <div class="div">
      <div class="overlap-group">
        <header class="header">
          <div class="logo">
            <img src="<?= Yii::getAlias('@web') ?>/images/Homepage/logomovie.png" alt="Logo Movie"/>
            <div class="desclogo">MovieVerse</div>
          </div>
          <div class="navbar">
            <div class="search">
              <input type="text" id="searchtext" name="O que quer ver?" placeholder="O que quer ver?" class="searchtext" />
              <img src="<?= Yii::getAlias('@web') ?>/images/Homepage/Iconsearch.png" alt="searchimg"/>
            </div>
            <a href=login.html>
            <div class="signin">
              <div class="descsignin">Sign in</div> 
            </div>
           </a>
            <div class="sidebarcircle"><img class="sidebar" src="img/Homepage/sidebar.png" /></div>
          </a>
          </div>
          <div class="titlefilme">
            <p class="p">John Wick 3 : Parabellum</p>
            <div class="rating">
              <div class="imdb">
                <img class="imdbimg" src="img/Homepage/imdb.png"/>
                <div class="ratingheader">86.0 / 100</div>
              </div>
              <div class="tomate">
                <img class="tomateimg" src="img/Homepage/tomate.png" />
                <div class="ratingheader">97%</div>
              </div>
            </div>
            <p class="descfilme">
              John Wick está a fugir depois de matar um membro da mafia internacional de assassinos e, com
              uma etiqueta de 14 milhões € pela sua cabeça, ele é alvo de assassinos de aluguer em todos os lugares.
            </p>
            <a href="https://www.youtube.com/watch?v=19ikl8vy4zs&t=2s" target="_blank" rel="noopener noreferrer">
              <div class="button">
                <img class="buttonplay" src="img/Homepage/youtube-logo.png"/>
                <div class="ver-trailer">VER TRAILER</div>
              </div></a>
          </div>
  </header>
<main>
    <div class="mostassisted">
      <div class="topicos">
        <div class="desctopicos">Mais Assistidos</div>
      </div>
      <div class="boxesportopicos">
        <div class="boxesmain">
          <a href=filme.html>
          <div class="equalizer"></div>
          </a>
          <div class="caractfilmes">USA, 2023</div>
          <div class="titulos">The Equalizer 3</div>
          <div class="rating1">
            <div class="imdb1">
              <img class="imdbimg" src="img/Homepage/imdb.png"/>
              <div class="ratingmain">68.0 / 100</div>
            </div>
            <div class="tomate1">
              <img class="tomateimg" src="img/Homepage/tomate.png"/>
              <div class="ratingmain">76%</div>
            </div>
          </div>
          <div class="caractfilmes">Ação,Thriller, Crime, Drama</div>
        </div>
        <div class="boxesmain">
          <a href=filme.html>
          <div class="batman"></div>
          </a>
          <div class="caractfilmes">USA, 2005</div>
          <a href=filme.html>
          <div class="titulos">Batman Begins</div>
          </a>
          <div class="rating1">
            <div class="imdb1">
              <img class="imdbimg" src="img/Homepage/imdb.png"/>
              <div class="ratingmain">82.0 / 100</div>
            </div>
            <div class="tomate1">
              <img class="tomateimg" src="img/Homepage/tomate.png"/>
              <div class="ratingmain">70%</div>
            </div>
          </div>
          <div class="caractfilmes">Ação, Aventura</div>
        </div>
        <div class="boxesmain">
          <a href=filme.html>
          <div class="spiderman"></div></a>
          <div class="caractfilmes">USA, 2018</div>
          <p class="titulos">Spider-Man : Into The Spider Verse</p>
          <div class="rating1">
            <div class="imdb1">
              <img class="imdbimg" src="img/Homepage/imdb.png"/>
              <div class="ratingmain">84.0 / 100</div>
            </div>
            <div class="tomate1">
              <img class="tomateimg" src="img/Homepage/tomate.png"/>
              <div class="ratingmain">87%</div>
            </div>
          </div>
          <div class="caractfilmes">Animação, Ação, Aventura</div>
        </div>
        <div class="boxesmain">
          <a href=filme.html>
          <div class="dunkirk"></div>
        </a>
          <div class="caractfilmes">USA, 2017</div>
          <div class="titulos">Dunkirk</div>
          <div class="rating1">
            <div class="imdb1">
              <img class="imdbimg" src="img/Homepage/imdb.png"/>
              <div class="ratingmain">78.0 / 100</div>
            </div>
            <div class="tomate1">
              <img class="tomateimg" src="img/Homepage/tomate.png"/>
              <div class="ratingmain">94%</div>
            </div>
          </div>
          <div class="caractfilmes">Ação, Drama, Historia</div>
        </div>
      </div>
    </div>
    <div class="novosfilmes">
      <div class="topicos">
        <div class="desctopicos">Novos Filmes</div>
      </div>
      <div class="boxesportopicos">
        <div class="boxesmain">
          <a href=filme.html>
          <div class="equalizer"></div>
          </a>
          <div class="caractfilmes">USA, 2023</div>
          <div class="titulos">The Equalizer 3</div>
          <div class="rating1">
            <div class="imdb1">
              <img class="imdbimg" src="img/Homepage/imdb.png"/>
              <div class="ratingmain">68.0 / 100</div>
            </div>
            <div class="tomate1">
              <img class="tomateimg" src="img/Homepage/tomate.png"/>
              <div class="ratingmain">76%</div>
            </div>
          </div>
          <div class="caractfilmes">Ação,Thriller, Crime, Drama</div>
        </div>
        <div class="boxesmain">
          <a href=filme.html>
          <div class="batman"></div>
          </a>
          <div class="caractfilmes">USA, 2005</div>
          <div class="titulos">Batman Begins</div>
          <div class="rating1">
            <div class="imdb1">
              <img class="imdbimg" src="img/Homepage/imdb.png"/>
              <div class="ratingmain">82.0 / 100</div>
            </div>
            <div class="tomate1">
              <img class="tomateimg" src="img/Homepage/tomate.png"/>
              <div class="ratingmain">70%</div>
            </div>
          </div>
          <div class="caractfilmes">Ação, Aventura</div>
        </div>
        <div class="boxesmain">
          <a href=filme.html>
          <div class="spiderman"></div>
        </a>
          <div class="caractfilmes">USA, 2018</div>
          <p class="titulos">Spider-Man : Into The Spider Verse</p>
          <div class="rating1">
            <div class="imdb1">
              <img class="imdbimg" src="img/Homepage/imdb.png"/>
              <div class="ratingmain">84.0 / 100</div>
            </div>
            <div class="tomate1">
              <img class="tomateimg" src="img/Homepage/tomate.png"/>
              <div class="ratingmain">87%</div>
            </div>
          </div>
          <div class="caractfilmes">Animação, Ação, Aventura</div>
        </div>
        <div class="boxesmain">
          <a href=filme.html>
          <div class="dunkirk"></div>
          </a>
          <div class="caractfilmes">USA, 2017</div>
          <div class="titulos">Dunkirk</div>
          <div class="rating1">
            <div class="imdb1">
              <img class="imdbimg" src="img/Homepage/imdb.png"/>
              <div class="ratingmain">78.0 / 100</div>
            </div>
            <div class="tomate1">
              <img class="tomateimg" src="img/Homepage/tomate.png"/>
              <div class="ratingmain">94%</div>
            </div>
          </div>
          <div class="caractfilmes">Ação, Drama, Historia</div>
        </div>
      </div>
    </div>
    <div class="atoresrelevantes">
      <div class="topicos">
        <div class="desctopicos">Atores Relevantes</div>
      </div>
      <div class="boxesportopicos">
        <a href="https://www.imdb.com/name/nm0000206/?ref_=nv_sr_srsg_0_tt_2_nm_6_q_kean" target="_blank" rel="noopener noreferrer">
          <div class="boxesmain">
            <div class="picture1"></div>
            <div class="titulos">Keanu Reeves</div>
          </div></a>
        <a href="https://www.imdb.com/name/nm0005351/?ref_=nv_sr_srsg_3_tt_2_nm_6_q_ryan" target="_blank" rel="noopener noreferrer">
          <div class="boxesmain">
            <div class="picture-2"></div>
            <div class="titulos">Ryan Reynolds</div>
          </div></a>
        <a href="https://www.imdb.com/name/nm3154303/?ref_=nv_sr_srsg_0_tt_0_nm_8_q_timo" target="_blank" rel="noopener noreferrer">
          <div class="boxesmain">
            <div class="picture-3"></div>
            <div class="titulos">Timothée Chalamet</div>
          </div></a>
        <a href="https://www.imdb.com/name/nm1631269/?ref_=nv_sr_srsg_0_tt_0_nm_8_q_chloe%2520g" target="_blank"rel="noopener noreferrer">
          <div class="boxesmain">
            <div class="picture-4"></div>
            <div class="titulos">Chloë Grace Moretz</div>
          </div></a>
      </div>
    </div>
  </main>
  <footer class="footer">
    <div class="social">
      <a href="https://www.facebook.com" target="_blank" rel="noopener noreferrer">
        <img class="socialimg" src="img/Homepage/facebook.png"/>
      </a>
      <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer">
        <img class="socialimg" src="img/Homepage/instagram.png"/>
      </a>
      <a href="https://www.twitter.com" target="_blank" rel="noopener noreferrer">
        <img class="socialimg" src="img/Homepage/twitter.png"/>
      </a>
      <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer">
        <img class="socialimg" src="img/Homepage/youtube.png"/>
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
</div>
