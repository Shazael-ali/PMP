<?php

use app\enums\ContentStatus;
use app\models\BusinessType;
use app\models\Country;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Inflector;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Customer $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="customer-form">



    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
        <div class='col-md-8'>

            <?= $form->field($model, 'name')->textInput(['style' => 'text-transform:capitalize', 'disabled' => !empty($model->name)]); ?>
        </div>
        <div class='col-md-4'> <?= $form->field($model, 'code')->textInput(['maxlength' => true, 'style' => 'text-transform: uppercase']) ?></div>
    </div>

    <?php if ($isCreated): ?>
        <div class="form-check form-switch">
            <?= $form->field($model, 'lead')->checkbox([
                'class' => 'form-check-input',
                'id' => 'lead-switch',

            ]) ?>
        </div>
    <?php endif; ?>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'business_id')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(BusinessType::find()->where(['status' => ContentStatus::ACTIVE])->all(), 'id', 'name'),
                'language' => 'en',
                'options' => ['placeholder' => 'Select a business ...'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]); ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'country_id')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Country::find()->where(['status' => ContentStatus::ACTIVE])->all(), 'id', 'name'),
                'language' => 'en',
                'options' => ['placeholder' => 'Select a Country ...'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]); ?>
        </div>

    </div>


    <?php if ($isUpdate) : ?>
        <?= $form->field($model, 'status')->dropDownList(
            ArrayHelper::map(ContentStatus::cases(), 'value', function ($row) {
                return Inflector::titleize($row->value);
            }),
        ) ?>
    <?php endif ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
