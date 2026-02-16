<?php
use yii\bootstrap5\Html;
?>

<div class="admin-default-index">
    <h2>Панель администратора</h2>
    <br>
    <div>
        <?= Html::a('Управление категориями', ['/admin/category'], ['class'=>'btn btn-outline-primary']) ?>
        <?= Html::a('Управление товарами', ['/admin/product'], ['class'=>'btn btn-outline-primary']) ?>
    
    </div>
</div>
