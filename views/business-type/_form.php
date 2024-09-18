<?php

use app\enums\ContentStatus;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Inflector;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\BusinessType $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="business-type-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true,'style' => 'text-transform:capitalize']) ?>

    <?php if($isUpdate):?>

    <?= $form->field($model, 'status')->dropDownList(
        ArrayHelper::map(ContentStatus::cases(), 'value', function ($row) {
            return Inflector::titleize($row->value);
        }),
    ) ?>

    <?php endif;?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
