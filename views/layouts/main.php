<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Url;


AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
$action = isset($this->params['action']) ? $this->params['action'] : '';
$session = isset($this->params['session']) ? $this->params['session'] : '';
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>
<?php if ( $action === 'index'): ?>
<div class="homepage-desktop">
    <div class="div">
      <div class="overlap-group">
        <header class="header">
          <div class="logo">
            <img class="logoimg" src="images/Homepage/logomovie.png" />
            <div class="desclogo">MovieVerse</div>
          </div>
          <div class="navbar">
            <div class="search">
              <input type="text" id="searchtext" name="O que quer ver?" placeholder="O que quer ver?" class="searchtext" />
              <img class="searchimg" src="images/Homepage/Iconsearch.png" />
            </div>
            <?php if ( !$session ): ?>
              <a href=<?= Url::to(['site/login'])  ?>>
              <div class="signin">
                <div class="descsignin">Sign in</div> 
              </div>
            <?php endif ?>
            <?php if ( $session): ?>
              <a href=<?= Url::to(['site/logout'])  ?>>
              <div class="signin">
                <div class="descsignin">Log out</div> 
              </div>
            <?php endif ?>
           </a>
            <div class="sidebarcircle"><img class="sidebar" src="images/Homepage/sidebar.png"/></div>
          </a>
          </div>
          <div class="titlefilme">
            <p class="p">John Wick 3 : Parabellum</p>
            <div class="rating">
              <div class="imdb">
                <img class="imdbimg" src="images/Homepage/imdb.png"/>
                <div class="ratingheader">86.0 / 100</div>
              </div>
              <div class="tomate">
                <img class="tomateimg" src="images/Homepage/tomate.png" />
                <div class="ratingheader">97%</div>
              </div>
            </div>
            <p class="descfilme">
              John Wick está a fugir depois de matar um membro da mafia internacional de assassinos e, com
              uma etiqueta de 14 milhões € pela sua cabeça, ele é alvo de assassinos de aluguer em todos os lugares.
            </p>
            <a href="https://www.youtube.com/watch?v=19ikl8vy4zs&t=2s" target="_blank" rel="noopener noreferrer">
              <div class="button">
                <img class="buttonplay" src="images/Homepage/youtube-logo.png"/>
                <div class="ver-trailer">VER TRAILER</div>
              </div></a>
          </div>
  </header>
    <?= $content ?>
<?php endif ?>
<?php if ( $action === 'login'): ?>
  <?= $content ?>
<?php endif ?>
<?php if ( $action === 'register'): ?>
  <?= $content ?>
<?php endif ?>
<!--
<header id="header">
    <?php
    NavBar::begin([
        'brandLabel' => Yii::$app->name,
        'brandUrl' => Yii::$app->homeUrl,
        'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top']
    ]);
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav'],
        'items' => [
            ['label' => 'Home', 'url' => ['/site/index']],
            ['label' => 'About', 'url' => ['/site/about']],
            ['label' => 'Contact', 'url' => ['/site/contact']],
            Yii::$app->user->isGuest
                ? ['label' => 'Login', 'url' => ['/site/login']]
                : '<li class="nav-item">'
                    . Html::beginForm(['/site/logout'])
                    . Html::submitButton(
                        'Logout (' . Yii::$app->user->identity->username . ')',
                        ['class' => 'nav-link btn btn-link logout']
                    )
                    . Html::endForm()
                    . '</li>'
        ]
    ]);
    NavBar::end();
    ?>
</header>

        -->
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
