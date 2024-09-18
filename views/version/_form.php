<?php

use app\enums\QuotationStatus;
use app\models\Currency;
use app\models\Quotation;
use kartik\number\NumberControl;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Inflector;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Version $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="version-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
    <?php if ($isCreate) : ?>
        <?= $form->field($model, 'file')->fileInput() ?>
        <p><?= $model->pdf_file ?></p>

        <?= $form->field($model, 'duration')->textInput(); ?>

        <div class="row">
            <div class='col-md-9'>

                <?= $form->field($model, 'amount')->widget(NumberControl::classname(), [
                    'maskedInputOptions' => [
                        'groupSeparator' => ',',
                        'radixPoint' => '.',
                        'digits' => 2,
                        'rightAlign' => false,
                        'removeMaskOnSubmit' => true, // Ensures the value is submitted without formatting
                    ],
                    'displayOptions' => ['class' => 'form-control'],
                ]); ?>
            </div>
            <div class='col-md-2'>

                <?= $form->field($model, 'currency_id')->dropDownList(
                    ArrayHelper::map(Currency::find()->all(), 'id', 'name'),
                ) ?>
            </div>
        </div>
        <?= $form->field($model, 'description')->textarea(['rows' => '6']) ?>
        <?= $form->field($model, 'reference')->textInput(['disabled' => 'disabled']) ?>
    <?php endif; ?>


    <?php if ($isUpdate) : ?>
        <?= $form->field($model, 'status')->dropDownList(
            ArrayHelper::map(QuotationStatus::cases(), 'value', function ($row) {
                return Inflector::titleize($row->value);
            }),
        ) ?>
    <?php endif ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
