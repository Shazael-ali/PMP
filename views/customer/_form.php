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

<div class="customer-form card shadow-sm">
    <div class="card-body">
        <?php $form = ActiveForm::begin(); ?>

        <div class="row mb-3">
            <div class='col-md-6'>
                <?= $form->field($model, 'name')->textInput([
                    'style' => 'text-transform:capitalize',
                    'disabled' => !empty($model->name),
                    'class' => 'form-control'
                ]); ?>
            </div>
            <div class='col-md-6'>
                <?= $form->field($model, 'code')->textInput([
                    'maxlength' => true,
                    'style' => 'text-transform: uppercase',
                    'class' => 'form-control'
                ]) ?>
            </div>
        </div>

        <?php if ($isCreated): ?>
            <div class="form-check form-switch mb-3">
                <?= $form->field($model, 'lead')->checkbox([
                    'class' => 'form-check-input',
                    'id' => 'lead-switch',
                ]) ?>
            </div>
        <?php endif; ?>

        <div class="row mb-3">
            <div class="col-md-6">
                <?= $form->field($model, 'business_id')->widget(Select2::classname(), [
                    'data' => ArrayHelper::map(BusinessType::find()->where(['status' => ContentStatus::ACTIVE])->all(), 'id', 'name'),
                    'language' => 'en',
                    'options' => ['placeholder' => 'Select a business ...', 'class' => 'form-control'],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]); ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'country_id')->widget(Select2::classname(), [
                    'data' => ArrayHelper::map(Country::find()->where(['status' => ContentStatus::ACTIVE])->all(), 'id', 'name'),
                    'language' => 'en',
                    'options' => ['placeholder' => 'Select a Country ...', 'class' => 'form-control'],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]); ?>
            </div>
        </div>

        <?php if ($isUpdate) : ?>
            <div class="mb-3">
                <?= $form->field($model, 'status')->dropDownList(
                    ArrayHelper::map(ContentStatus::cases(), 'value', function ($row) {
                        return Inflector::titleize($row->value);
                    }),
                    ['class' => 'form-select']
                ) ?>
            </div>
        <?php endif ?>

        <?php if ($isCreated): ?>
            <h5>Contact Information</h5>
            <div class="row mb-3">
                <div class='col-md-6'>
                    <?= $form->field($modelContact, 'name')->textInput([
                        'class' => 'form-control'
                    ]); ?>
                </div>
                <div class='col-md-6'>
                    <?= $form->field($modelContact, 'email')->textInput([
                        'maxlength' => true,
                        'class' => 'form-control'
                    ]) ?>
                </div>
            </div>
            <div class="row mb-3">
                <div class='col-md-6'>
                    <?= $form->field($modelContact, 'job_position')->textInput([
                        'class' => 'form-control'
                    ]); ?>
                </div>
                <div class='col-md-6'>
                    <?= $form->field($modelContact, 'phone')->textInput([
                        'maxlength' => true,
                        'class' => 'form-control'
                    ]) ?>
                </div>
            </div>
        <?php endif ?>

        <div class="form-group mt-4 text-center">
            <?= Html::submitButton($isCreated ? 'Create' : 'Update', ['class' => 'btn btn-success px-4 mx-auto']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>