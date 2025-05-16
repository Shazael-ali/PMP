<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\enums\UserType;
use app\widgets\Alert;
use kartik\sidenav\SideNav;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">

<head>
    <title><?= Html::encode($this->title) ?></title>
    <?= Html::cssFile('@web/sass/layout.scss') ?>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
        rel="stylesheet">
    <?php $this->head() ?>
</head>

<body class="d-flex flex-column h-100">

    <?php $this->beginBody() ?>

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

                ['label' => 'Customers', 'url' => ['/customer/index']],
                ['label' => 'Contacts', 'url' => ['/contact/index']],
                ['label' => 'Quotation', 'url' => ['/quotation/index']],
                ['label' => 'Users', 'url' => ['/user/index']],
                ['label' => 'Projects', 'url' => ['/project/index']],
                ['label' => 'Invoices', 'url' => ['/invoice/index']],
                [
                    'label' => 'More',
                    'items' => [
                        ['label' => 'Business Type', 'url' => '/business-type/index'],
                        ['label' => 'Quotation Type', 'url' => '/quotation-type/index'],
                        ['label' => 'Currency', 'url' => '/currency/index'],
                        ['label' => 'Phases', 'url' => '/phase/index'],
                        ['label' => 'Services', 'url' => '/service/index'],
                        ['label' => 'Country', 'url' => '/country/index'],
                        ['label' => 'Invoice Source', 'url' => '/invoice-source/index']
                    ],
                ],
                Yii::$app->user->isGuest
                    ? ['label' => 'Login', 'url' => ['/site/login']]
                    : '<li class="nav-item logout-nav-item">'
                    . Html::beginForm(['/site/logout'])
                    . Html::submitButton(
                        'Logout (' . Yii::$app->user->identity->email . ')',
                        ['class' => 'nav-link btn btn-link logout']
                    )
                    . Html::endForm()
                    . '</li>'
            ]
        ]);
        NavBar::end();
        ?>
    </header>

    <main id="main" class="flex-shrink-0" role="main">
        <div class="container mb-5">
            <div class='row'>
                <div class='col-md-12'>
                    <?php if (!empty($this->params['breadcrumbs'])) : ?>
                        <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
                    <?php endif ?>
                    <?= Alert::widget() ?>
                    <?= $content ?>
                </div>
            </div>
        </div>
    </main>

    <footer id="footer" class="mt-auto py-3 bg-light">
        <div class="container">
            <div class="row text-muted">
                <div class="col-md-12 text-center text-md-center">
                    Copyright &copy; <?= date('Y') ?>
                    Powered by
                    <a href="https://codendot.com/" class="text-black fw-bold">
                        Codendot
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>