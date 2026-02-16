<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Авторизация';
$this->params['breadcrumbs'][] = $this->title;
?>



<div class="site-login">
    <div class="login-container">
        <div class="login-header">
            <h3>Добро пожаловать</h3>
            <div class="subtitle">Войдите в свой аккаунт</div>
        </div>

        <?php $form = ActiveForm::begin([
            'id' => 'login-form',
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'form-label'],
                'inputOptions' => ['class' => 'form-control'],
                'errorOptions' => ['class' => 'help-block'],
            ],
        ]); ?>

        <?= $form->field($model, 'login')->textInput([
            'autofocus' => true,
            'placeholder' => 'Введите ваш логин'
        ]) ?>

        <?= $form->field($model, 'password')->passwordInput([
            'placeholder' => 'Введите ваш пароль'
        ]) ?>

        <?= $form->field($model, 'rememberMe')->checkbox([
            'template' => "<div class=\"form-check\">{input} {label}</div>\n<div>{error}</div>",
            'checkboxTemplate' => "<div class=\"form-check\">{input} {label}</div>\n<div>{error}</div>",
            'class' => 'form-check-input',
            'labelOptions' => ['class' => 'form-check-label'],
        ]) ?>

        <div class="form-group">
            <?= Html::submitButton('Войти', [
                'class' => 'btn btn-primary',
                'name' => 'login-button'
            ]) ?>
        </div>

        <div class="register-link">
            <p>
                Нет аккаунта?
                <?= Html::a('Зарегистрироваться', ['site/register']) ?>
            </p>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>