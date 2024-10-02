<?php

use app\enums\ContentStatus;
use app\enums\DurationPhase;
use app\enums\ProjectStatus;
use app\enums\ServiceStatus;
use app\models\Currency;
use app\models\Service;
use kartik\date\DatePicker;
use kartik\datetime\DateTimePicker;
use kartik\number\NumberControl;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Inflector;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\ProjectService $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="project-service-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'project_id')->textInput(['value' => $model->project->name, 'disabled' => true]) ?>

    <?= $form->field($model, 'service_id')->dropDownList(ArrayHelper::map(Service::find()->all(), 'id', 'name')) ?>



    <div class="row">
        <div class='col-md-9'>

            <?= $form->field($model, 'price')->widget(NumberControl::classname(), [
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


    <?= $form->field($model, 'duration')->dropdownList(
        ArrayHelper::map(DurationPhase::cases(), 'value', function ($row) {
            return  Inflector::titleize($row->value);
        })
    ) ?>
    <div class='row'>
        <div class='col-md-6'>
             <?php //$form->field($model, 'start_date')->widget(DateTimePicker::classname(), [
               // 'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
               // 'pluginOptions' => [
                   // 'autoclose' => true,
                   // 'format' => 'yyyy-MM-dd HH:i:ss',
                //],
                // 'convertFormat' => true,
           // ]);
            ?>

               <?= $form->field($model, 'start_date')->widget(DatePicker::classname(), [
                    'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
                    'convertFormat' => true,
                    'options' => [
                        // 'disabled' => true,

                    ],
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'yyyy-MM-dd',

                    ]
                ]); ?>



        </div>
        <div class='col-md-6'>
             <?php if ($isUpdate) : ?>
            <?php // $form->field($model,'next_due_date')->widget(DateTimePicker::classname(),[
                //'type'=> DateTimePicker::TYPE_COMPONENT_PREPEND,
                //'convertFormat' => true,
                //'options' => [
                 //'disabled' => true,

                //],
                //'pluginOptions'=>[

                    // 'format' => 'yyyy-MM-dd HH:i:ss',

               // ]
           // ]);
            ?>
             <?= $form->field($model, 'next_due_date')->widget(DatePicker::classname(), [
                    'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
                    'convertFormat' => true,
                    'options' => [
                        'disabled' => true,

                    ],
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'yyyy-MM-dd',

                    ]
                ]); ?>
             <?php endif ?>
        </div>
    </div>


    <?php if ($isUpdate) : ?>
        <?= $form->field($model, 'status')->dropDownList(
            ArrayHelper::map(ServiceStatus::cases(), 'value', function ($row) {
                return Inflector::titleize($row->value);
            }),
        ) ?>
    <?php endif ?>



    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
