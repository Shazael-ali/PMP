<?php

use app\enums\ContentStatus;
use app\models\Customer;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Inflector;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\contact $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="contact-form">

    <?php $form = ActiveForm::begin(); ?>

     <?= $form->field($model, 'customer_id')->widget(Select2::classname(), [
        'data' => ArrayHelper::map(Customer::find()->where(['status' => ContentStatus::ACTIVE])->all(), 'id', 'name'),
        'language' => 'en',
        'options' => ['placeholder' => 'Select a Customer ...'],
        'pluginOptions' => [
            'allowClear' => true,
            'disabled' => !empty($model->customer_id) ? true : false,
        ],
    ]); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true,'style' => 'text-transform:capitalize']) ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'job_position')->textInput(['maxlength' => true,'style' => 'text-transform:capitalize']) ?>

    <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>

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
