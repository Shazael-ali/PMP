<?php

use app\enums\ContentStatus;
use app\enums\QuotationStatus;
use app\models\Customer;
use app\models\Quotation;
use app\models\QuotationType;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Inflector;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Quotation $model */
/** @var yii\widgets\ActiveForm $form */

?>

<div class="quotation-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'customer_id')->widget(Select2::classname(), [
        'data' => ArrayHelper::map(Customer::find()->where(['status' => ContentStatus::ACTIVE])->all(), 'id', 'name'),
        'language' => 'en',
        'options' => ['placeholder' => 'Select a Customer ...'],
        'pluginOptions' => [
            'allowClear' => true,
            'disabled' => !empty($model->customer_id) ? true : false,
        ]
    ]); ?>

    <?= $form->field($model, 'quotation_type_id')->widget(Select2::classname(), [
        'data' => ArrayHelper::map(QuotationType::find()->where(['status' => ContentStatus::ACTIVE])->all(), 'id', 'name'),
        'language' => 'en',
        'options' => ['placeholder' => 'Select a quotation type ...'],
        'pluginOptions' => [
            'allowClear' => true
        ]
    ]); ?>

<?= $form->field($model, 'status')->widget(Select2::classname(), [
    'data' => QuotationStatus::listData(),
    'language' => 'en',
    'options' => ['placeholder' => 'Select a Status ...'],
    'pluginOptions' => [
        'allowClear' => true
    ]
]); ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>