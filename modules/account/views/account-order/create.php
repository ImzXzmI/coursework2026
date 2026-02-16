<?php

use app\models\PayType;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\LinkPager;
use yii\helpers\Html;
use yii\widgets\ListView;

/** @var yii\web\View $this */
/** @var app\models\Order $model */

$this->title = 'Создание заказа';
?>
<div class="cart-index">

    <h4 class="mb-5"><?= Html::encode($this->title) ?></h4>
    
    <div class="alert alert-info fs-3 mb-4 d-flex align-items-center">
        <i class="bi bi-cart-check me-3"></i>
        Общее количество товаров в заказе: <strong class="mx-2"><?= $cart->amount ?></strong> 
        на сумму: <strong class="mx-2"><?= number_format($cart->total, 0, '', ' ') ?> ₽</strong>
    </div>

    <?= ListView::widget([
        'dataProvider' => $dataProvider,
        'itemOptions' => ['class' => 'item mb-3'],
        'itemView' => "item-create",
        "layout" => "{items}\n<div class='mt-4'>{pager}</div>",
        "pager" => [
            "class" => LinkPager::class,
        ]
    ]) ?>
    
    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'mt-4 p-4 bg-light rounded-3 shadow-sm']
    ]) ?>
    
    <div class="row align-items-end">
        <div class="col-md-8">
            <?= $form->field($model, 'pay_type_id', [
                'options' => ['class' => 'mb-0'],
                'inputOptions' => [
                    'class' => 'form-select form-select-lg',
                    'style' => 'max-width: 400px;'
                ]
            ])->dropDownList(PayType::getPayTypes(), [
                "prompt" => "Выберите способ оплаты",
                'class' => 'form-select form-select-lg'
            ])->label('Способ оплаты', ['class' => 'form-label fw-bold mb-2']) ?>
        </div>
        <div class="col-md-4 text-md-end">
            <?= Html::submitButton("Создать заказ", [
                "class" => "btn btn-primary",
                'style' => 'min-width: 200px;'
            ]) ?>
        </div>
    </div>
    
    <?php ActiveForm::end() ?>

</div>

