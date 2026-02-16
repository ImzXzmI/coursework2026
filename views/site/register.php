<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var ActiveForm $form */
?>



<div class="site-register">
    <div class="register-container">
        <div class="register-header">
            <h3>Регистрация</h3>
            <div class="subtitle">Присоединяйтесь к нашему сообществу</div>
        </div>

        <?php $form = ActiveForm::begin([
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{hint}\n{error}",
                'labelOptions' => ['class' => 'form-label'],
                'inputOptions' => ['class' => 'form-control'],
                'errorOptions' => ['class' => 'help-block'],
            ]
        ]); ?>

        <?= $form->field($model, 'name')->textInput(['placeholder' => 'Введите ваше имя']) ?>
        
        <?= $form->field($model, 'login')->textInput(['placeholder' => 'Придумайте логин']) ?>
        
        <?= $form->field($model, 'password')->passwordInput(['placeholder' => '●●●●●●●●']) ?>
        
        <?= $form->field($model, 'email')->textInput(['placeholder' => 'example@email.com', 'type' => 'email']) ?>

        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="privacy-policy" required>
            <label class="form-check-label" for="privacy-policy">
                Я соглашаюсь с <a href="#" target="_blank">политикой конфиденциальности</a> и 
                <a href="#" target="_blank">условиями использования</a>
            </label>
        </div>

        <div class="form-group">
            <?= Html::submitButton('Зарегистрироваться', ['class' => 'btn btn-primary']) ?>
        </div>

        <div class="login-link">
            <p>
                Уже есть аккаунт?
                <?= Html::a('Войти', ['site/login']) ?>
            </p>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>