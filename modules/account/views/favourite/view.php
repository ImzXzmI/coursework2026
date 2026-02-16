<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Product $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Каталог', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="product-view product-page">

    <h3 class="product-view__title"><?= Html::encode($this->title) ?></h3>

    <p class="product-view__back-link">
        <?= Html::a('Назад', ['index'], ['class' => 'btn btn-outline-info product-view__back-btn']) ?>
    </p>

    <div class="product-view__container">
        <div class="product-view__gallery">
            <?= Html::img("/img/{$model->productImages[0]->photo}", [
                "class" => "product-view__main-image",
                "alt" => $model->title
            ]) ?>
            
            <!-- Место для миниатюр, если они есть -->
            <div class="product-view__thumbnails">
                <?php if (count($model->productImages) > 1): ?>
                    <?php foreach ($model->productImages as $index => $image): ?>
                        <?php if ($index > 0): ?>
                            <?= Html::img("/img/{$image->photo}", [
                                "class" => "product-view__thumbnail",
                                "alt" => $model->title . " - вид {$index}",
                                "data-image-index" => $index
                            ]) ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="product-view__details">
             <h4 class="product-view__specs-title">Характеристики: </h4>
            <?= DetailView::widget([
                'model' => $model,
                'options' => ['class' => 'product-view__details-table'],
                'attributes' => [
                    [
                        'attribute' => 'title',
                        'labelOptions' => ['class' => 'product-view__attribute-label'],
                        'contentOptions' => ['class' => 'product-view__attribute-value'],
                    ],
                    [
                        'attribute' => 'amount',
                        'labelOptions' => ['class' => 'product-view__attribute-label'],
                        'contentOptions' => ['class' => 'product-view__attribute-value'],
                    ],
                    [
                        'attribute' => 'price',
                        'value' => function($model) {
                            return number_format($model->price, 2, ',', ' ') . ' ₽';
                        },
                        'labelOptions' => ['class' => 'product-view__attribute-label'],
                        'contentOptions' => ['class' => 'product-view__price-value'],
                    ],
                    [
                        "attribute" => 'category_id',
                        "value" => $model->category->title,
                        'labelOptions' => ['class' => 'product-view__attribute-label'],
                        'contentOptions' => ['class' => 'product-view__attribute-value'],
                    ],
                    [
                        "attribute" => 'description',
                        "format" => "html",
                        'labelOptions' => ['class' => 'product-view__attribute-label'],
                        'contentOptions' => ['class' => 'product-view__description-value'],
                    ],
                ],
            ]) ?>
            

    </div>
            
           
        </div>
    </div>
    
</div>