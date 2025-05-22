<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\enums\UserType;
use app\widgets\Alert;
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

<body class="d-flex flex-column">

    <?php $this->beginBody() ?>

    <header id="header">
        <?php
        // NavBar::begin([
        //     'brandLabel' => Yii::$app->name,
        //     'brandUrl' => Yii::$app->homeUrl,
        //     'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top']
        // ]);
        // echo Nav::widget([
        //     'options' => ['class' => 'navbar-nav'],
        //     'items' => [

        //         ['label' => 'Customers', 'url' => ['/customer/index']],
        //         ['label' => 'Contacts', 'url' => ['/contact/index']],
        //         ['label' => 'Quotation', 'url' => ['/quotation/index']],
        //         ['label' => 'Users', 'url' => ['/user/index']],
        //         ['label' => 'Projects', 'url' => ['/project/index']],
        //         ['label' => 'Invoices', 'url' => ['/invoice/index']],
        //         [
        //             'label' => 'More',
        //             'items' => [
        //                 ['label' => 'Business Type', 'url' => '/business-type/index'],
        //                 ['label' => 'Quotation Type', 'url' => '/quotation-type/index'],
        //                 ['label' => 'Currency', 'url' => '/currency/index'],
        //                 ['label' => 'Phases', 'url' => '/phase/index'],
        //                 ['label' => 'Services', 'url' => '/service/index'],
        //                 ['label' => 'Country', 'url' => '/country/index'],
        //                 ['label' => 'Invoice Source', 'url' => '/invoice-source/index']
        //             ],
        //         ],
        //         Yii::$app->user->isGuest
        //             ? ['label' => 'Login', 'url' => ['/site/login']]
        //             : '<li class="nav-item logout-nav-item">'
        //             . Html::beginForm(['/site/logout'])
        //             . Html::submitButton(
        //                 'Logout (' . Yii::$app->user->identity->email . ')',
        //                 ['class' => 'nav-link btn btn-link logout']
        //             )
        //             . Html::endForm()
        //             . '</li>'
        //     ]
        // ]);
        // NavBar::end();
        // 
        ?>
    </header>

    <main id="main" class="flex-shrink-0" role="main">
        <div class="main-containere container mb-3">
            <div class='row'>
                <div class='col-xl-3 col-4'>
                    <div class="sidebar-container">
                        <div class="sidebar-header mb-4 d-flex align-items-center">
                            <a href="<?= Yii::$app->urlManager->createUrl(['/dashboard']) ?>" class="text-center w-100">
                                <h5 class="mb-2 mt-2 text-center fw-bold w-100 text-black">
                                    Codendot Payment Manager
                                </h5>
                            </a>
                        </div>

                        <div class="sidebar-nav">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center <?= Yii::$app->controller->id == 'customer' ? 'active' : '' ?>"
                                        href="<?= Yii::$app->urlManager->createUrl(['/customer/index']) ?>">
                                        <i class="bi bi-people me-2"></i>
                                        <span>Customers</span>
                                    </a>
                                </li>
                                <!---->
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center <?= Yii::$app->controller->id == 'quotation' ? 'active' : '' ?>"
                                        href="<?= Yii::$app->urlManager->createUrl(['/quotation/index']) ?>">
                                        <i class="bi bi-file-earmark-text me-2"></i>
                                        <span>Quotation</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center <?= Yii::$app->controller->id == 'project' ? 'active' : '' ?>"
                                        href="<?= Yii::$app->urlManager->createUrl(['/project/index']) ?>">
                                        <i class="bi bi-kanban me-2"></i>
                                        <span>Projects</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center <?= Yii::$app->controller->id == 'invoice' ? 'active' : '' ?>"
                                        href="<?= Yii::$app->urlManager->createUrl(['/invoice/index']) ?>">
                                        <i class="bi bi-receipt me-2"></i>
                                        <span>Invoices</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center <?= Yii::$app->controller->id == 'service' ? 'active' : '' ?>"
                                        href="<?= Yii::$app->urlManager->createUrl(['/service/index']) ?>">
                                        <i class="bi bi-gear-wide-connected me-2"></i>
                                        <span>Services</span>
                                    </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <button class="nav-link dropdown-toggle d-flex align-items-center w-100"
                                        id="moreDropdown"
                                        role="button"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="bi bi-three-dots me-2"></i>
                                        <span>More</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-start w-100" aria-labelledby="moreDropdown">
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center <?= Yii::$app->controller->id == 'contact' ? 'active' : '' ?>"
                                                href="<?= Yii::$app->urlManager->createUrl(['/contact/index']) ?>">
                                                <i class="bi bi-person-lines-fill me-2"></i>
                                                <span>Contacts</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center <?= Yii::$app->controller->id == 'currency' ? 'active' : '' ?>"
                                                href="<?= Yii::$app->urlManager->createUrl(['/currency/index']) ?>">
                                                <i class="bi bi-currency-exchange me-2"></i>
                                                <span>Currency</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center <?= Yii::$app->controller->id == 'phase' ? 'active' : '' ?>"
                                                href="<?= Yii::$app->urlManager->createUrl(['/phase/index']) ?>">
                                                <i class="bi bi-layers me-2"></i>
                                                <span>Phases</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center <?= Yii::$app->controller->id == 'country' ? 'active' : '' ?>"
                                                href="<?= Yii::$app->urlManager->createUrl(['/country/index']) ?>">
                                                <i class="bi bi-geo-alt me-2"></i>
                                                <span>Country</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center <?= Yii::$app->controller->id == 'business-type' ? 'active' : '' ?>"
                                                href="<?= Yii::$app->urlManager->createUrl(['/business-type/index']) ?>">
                                                <i class="bi bi-building me-2"></i>
                                                <span>Business Type</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center <?= Yii::$app->controller->id == 'quotation-type' ? 'active' : '' ?>"
                                                href="<?= Yii::$app->urlManager->createUrl(['/quotation-type/index']) ?>">
                                                <i class="bi bi-file-earmark-ruled me-2"></i>
                                                <span>Quotation Type</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center <?= Yii::$app->controller->id == 'invoice-source' ? 'active' : '' ?>"
                                                href="<?= Yii::$app->urlManager->createUrl(['/invoice-source/index']) ?>">
                                                <i class="bi bi-file-earmark-arrow-up me-2"></i>
                                                <span>Invoice Source</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center <?= Yii::$app->controller->id == 'user' ? 'active' : '' ?>"
                                                href="<?= Yii::$app->urlManager->createUrl(['/user/index']) ?>">
                                                <i class="bi bi-person-badge me-2"></i>
                                                <span>Users</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>

                            <div class="mt-4 pt-2 border-top">
                                <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'd-grid']) ?>
                                <?= Html::submitButton(
                                    '<i class="bi bi-box-arrow-right me-2"></i> Logout (' . Yii::$app->user->identity->email . ')',
                                    ['class' => 'btn btn-outline-danger']
                                ) ?>
                                <?= Html::endForm() ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class='col-xl-9 col-8 pt-3'>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous">
    </script>
</body>

</html>
<?php $this->endPage() ?>