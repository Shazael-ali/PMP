<?php

use app\enums\ContentStatus;
use app\models\Country;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Inflector;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\InvoiceSource $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="invoice-source-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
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
    <div class="row">

        <div class="col-md-6">

            <?= $form->field($model, 'tax')->textInput(['type'=>'number','min'=>'0','placeholder'=>'type only positive number']) ?>

        </div>
        <div class="col-md-6">

            <?php if ($isUpdate): ?>

                <?= $form->field($model, 'status')->dropDownList(
                    ArrayHelper::map(ContentStatus::cases(), 'value', function ($row) {
                        return Inflector::titleize($row->value);
                    }),
                ) ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'address')->textarea(['rows' => '6']) ?>

        </div>
    </div>

    <div class="form-check form-switch ">
        <?= $form->field($model, 'omit_tax')->checkbox([
            'class' => 'form-check-input',
        ]) ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
