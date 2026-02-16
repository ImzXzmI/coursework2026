<?php

use app\models\Order;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ListView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\modules\account\models\AccountSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Личный кабинет';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-index">

    <h3><?= Html::encode($this->title) ?></h3>

    <p>
        <?= Html::a('Любимые товары', ['/account/favourite'], ['class' => 'btn btn-outline-success']) ?>
     <!--   Html::a('Отправить email', ['send-mail'], ['class' => 'btn btn-outline-primary']) -->
    </p>

    <?php Pjax::begin(); ?>
<div class="d-flex flex-wrap gap-4 justify-content-between align-items-start">
    <div class="sort-block">
        <div class="sort-label">Сортировка:</div>
        <div class="sort-links d-flex gap-2 align-items-center">
            <?= $dataProvider->sort->link('created_at') ?>
            <span class="separator">|</span>
            <?= $dataProvider->sort->link('total') ?>
        </div>
    </div>
    
    <div class="filter-block">
        <div class="filter-label">Фильтр:</div>
        <div class="filter-form">
            <?php echo $this->render('_search', ['model' => $searchModel]); ?>
        </div>
    </div>
</div>

    <?= ListView::widget([
        'dataProvider' => $dataProvider,
        'itemOptions' => ['class' => 'item'],
        'itemView' => 'item',
    ]) ?>

    <?php Pjax::end(); ?>

</div>