<?php
use yii\bootstrap5\Html;
?>

<div class="card m-auto product-card glass-card col d-flex" style="max-width: 18rem;">

    <?= Html::a(
        Html::img(
            "/img/{$model->product->productImages[0]->photo}",
            ["class" => "w-100 product-image"]
        ),
        ["view", "id" => $model->product->id]
    ) ?>

    <div class="card-body product-card-body">

        <h5 class="card-title fs-4 product-title">
            <?= Html::a(
                $model->product->title,
                ["/catalog/view", "id" => $model->product->id]
,
                ["class" => "text-decoration-none product-link"]
            ) ?>
        </h5>

        <div class="card-text product-details">
            <div class="product-category">
                <span class="text-secondary category-label">Категория: </span>
                <span class="category-value"><?= $model->product->category->title ?></span>
            </div>

            <div class="product-price d-flex justify-content-end fw-semibold fs-3 align-items-baseline">
                <?= $model->product->price ?>
                <span class="fw-normal fs-5 currency">&#8381;</span>
            </div>
        </div>

        <div class="product-actions">
            <div class="favourite-action">
                <?= Yii::$app->user?->identity?->isClient
                    ? Html::a(
                        !empty($model->status) ? "💗" : "🤍",
                        ["change", "product_id" => $model->product->id],
                        ['class' => "text-decoration-none btn-favourite favourite-icon"]
                    )
                    : ""
                ?>
            </div>
        </div>

    </div>
</div>
