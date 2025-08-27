<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var yii\base\DynamicModel $model */
/** @var string|null $greeting */

$this->title = 'Strona Projektu';
?>
<div class="site-project">
    <div class="bg-light p-5 rounded shadow-sm mb-4">
        <h1 class="mb-3">Strona Projektu</h1>
        <p>Wypełnij formularz poniżej!</p>
    </div>

    <?php if ($greeting): ?>
        <div class="alert alert-success">
            <?= Html::encode($greeting) ?>
        </div>
    <?php endif; ?>

    <div class="card shadow p-4">
        <h3>Formularz powitania</h3>
        <?php $form = ActiveForm::begin(); ?>
            <?= $form->field($model, 'name')->textInput(['maxlength' => true])->label('Twoje imię') ?>
            <div class="form-group mt-3">
                <?= Html::submitButton('Wyślij', ['class' => 'btn btn-primary']) ?>
            </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>
