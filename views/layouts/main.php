<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\models\Cart;
use app\assets\AppAsset;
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
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/img/logo.png')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= 'ImXmI магазин кольчужных украшений' ?></title>
    <?php $this->head() ?>
    
</head>
<body class="d-flex flex-column h-100 soft-neutral-theme">
<?php $this->beginBody() ?>

<header id="header">
    <?php
    NavBar::begin([
'brandLabel' => Html::img(
    "@web/img/logo.png",
    ['style' => 'height:35px; margin-right:8px;']
) . 'ImXmI',
        'brandUrl' => ['/site/index'],
        'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top navbar-soft-elegant']
    ]);
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav'],
        'items' => [
            ['label' => 'Каталог', 'url' => ['/catalog']],
            

            Yii::$app->user->isGuest
                ?['label' => 'Регистрация', 'url' => ['/site/register']]
                : "",

            !Yii::$app->user->isGuest && Yii::$app->user->identity->isClient
                    ? ['label' => 'Личный кабинет', 'url' => ['/account']]
                    : "",

            !Yii::$app->user->isGuest &&  Yii::$app->user->identity->isAdmin
                ?['label' => 'Панель администратора', 'url' => ['/admin']]
                : "",



             Yii::$app->user->isGuest
                    ? ['label' => 'Вход', 'url' => ['/site/login']]
                    : '<li class="nav-item">'
                    . Html::beginForm(['/site/logout'])
                    . Html::submitButton(
                        'Выход (' . Yii::$app->user->identity->login . ')',
                        ['class' => 'nav-link btn btn-link logout']
                    )
                    . Html::endForm()
                    . '</li>'
            ]
        ]);
        ?>
        <div class="text-white flex-grow-1 justify-content-end text-end">
            <div class="d-flex gap-2 flex-grow-1 justify-content-end text-end ">
                <?= Html::a(
                    "🛒 <span id='cart-count'>" . Cart::getCount() . "</span>",
                    ["/account/cart"],
                    ['class' => "text-secondary btn-soft-logout text-decoration-none"]
                )
                ?>

            </div>
        </div>
        <?php
        NavBar::end();
        ?>
</header>

<main id="main" class="flex-shrink-0" role="main">
    <div class="container">
        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget([
                'links' => $this->params['breadcrumbs'],
                'options' => ['class' => 'breadcrumb breadcrumb-soft']
            ]) ?>
        <?php endif ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer id="footer" class="mt-auto footer-soft">
    <div class="container">
        <div class="row">
            <!-- Колонка 1: Навигация -->
            <div class="col-md-4 mb-4 mb-md-0">
                <h5 class="footer-title">Навигация</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <?= Html::a('Главная', ['/site/index'], [
                            'class' => 'text-decoration-none footer-link'
                        ]) ?>
                    </li>
                    <li class="mb-2">
                        <?= Html::a('Каталог', ['/catalog'], [
                            'class' => 'text-decoration-none footer-link'
                        ]) ?>
                    </li>
                    <?php if (!Yii::$app->user->isGuest): ?>
                    <li class="mb-2">
                        <?= Html::a('Личный кабинет', ['/account'], [
                            'class' => 'text-decoration-none footer-link'
                        ]) ?>
                    </li>
                    <?php else: ?>
                    <li class="mb-2">
                        <?= Html::a('Вход', ['/site/login'], [
                            'class' => 'text-decoration-none footer-link'
                        ]) ?>
                    </li>
                    <li>
                        <?= Html::a('Регистрация', ['/site/register'], [
                            'class' => 'text-decoration-none footer-link'
                        ]) ?>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <!-- Колонка 2: Контакты -->
            <div class="col-md-4 mb-4 mb-md-0">
                <h5 class="footer-title">Контакты</h5>
                <div class="footer-contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>г. Москва, ул. Примерная, 123</span>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-phone"></i>
                    <span>+7 (999) 123-45-67</span>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>info@example.com</span>
                </div>
                
            
            </div>
            
            <!-- Колонка 3: Режим работы и информация -->
            <div class="col-md-4">
                <h5 class="footer-title">Режим работы</h5>
                <div class="working-hours">
                    <p>
                        <span class="day">Пн-Пт:</span>
                        <span class="time">9:00 - 20:00</span>
                    </p>
                    <p>
                        <span class="day">Суббота:</span>
                        <span class="time">10:00 - 18:00</span>
                    </p>
                    <p>
                        <span class="day">Воскресенье:</span>
                        <span class="time">Выходной</span>
                    </p>
                </div>
                
                <h5 class="footer-title mt-4">Информация</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <?= Html::a('О нас', ['/site/about'], [
                            'class' => 'text-decoration-none footer-link'
                        ]) ?>
                    </li>
                    <li class="mb-2">
                        <?= Html::a('Доставка и оплата', ['/site/delivery'], [
                            'class' => 'text-decoration-none footer-link'
                        ]) ?>
                    </li>
                    <li class="mb-2">
                        <?= Html::a('Политика конфиденциальности', ['/site/privacy'], [
                            'class' => 'text-decoration-none footer-link'
                        ]) ?>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Нижняя часть футера -->
        <div class="footer-copyright">
            <div class="row">
                <div class="col-md-6 text-md-start text-center mb-2 mb-md-0">
                    &copy; <?= date('Y') ?> ImXmI. Все права защищены.
                </div>
                <div class="col-md-6 text-md-end text-center">

            </div>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>