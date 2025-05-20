<?php
use app\enums\ContentStatus;
use app\enums\ProjectStatus;
use app\enums\QuotationStatus;
use app\models\Customer;
use app\models\Project;
use app\models\Quotation;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Inflector;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Project $model */
/** @var yii\widgets\ActiveForm $form */

if (isset($customerSelected) && !empty($customerSelected)) {
    $model->customer_id = $customerSelected;
}

if (isset($quotation) && !empty($quotation)) {
    $model->quotation_id = $quotation->id;
}

// Add JavaScript to initialize the dependent dropdowns
$script = <<<JS
$(document).ready(function() {
    // Trigger change on the customer dropdown to load quotations
    if ($('#cus-id').val()) {
        $('#cus-id').trigger('change');
        
        // If we have a quotation ID, select it after a short delay
        setTimeout(function() {
            if ($('#subcust-id').find("option[value='{$model->quotation_id}']").length) {
                $('#subcust-id').val('{$model->quotation_id}').trigger('change');
            }
        }, 500);
    }
});
JS;
$this->registerJs($script);
?>


<div class="project-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'customer_id')->widget(Select2::classname(), [
        'data' => Customer::getCustomers(),
        'language' => 'en',
        'options' => [
            'placeholder' => 'Select a Customer ...',
            'id' => 'cus-id',
        ],
        'pluginOptions' => [
            'allowClear' => true,
        ],
    ]) ?>
    
    <?= $form->field($model, 'quotation_id')->widget(DepDrop::classname(), [
        'type' => DepDrop::TYPE_SELECT2,
        'data' => [], // We'll load this via AJAX
        'options' => [
            'id' => 'subcust-id', 
            'placeholder' => 'Select a quotation...',
        ],
        'pluginOptions' => [
            'depends' => ['cus-id'],
            'url' => Url::to(['/project/quotation-list']),
            'loadingText' => 'Loading quotations...',
            'allowClear' => true,
            'initialize' => true,
        ],
    ]) ?>

    <?= $form->field($model, 'curn_phase')->widget(DepDrop::classname(), [
        'type' => DepDrop::TYPE_SELECT2,
        'data' => Quotation::getPhaseQuotation($model->customer_id,$model->quotation_id),
        'options' => ['id' => 'cus-phase', 'placeholder' => 'Select a Phase...'],
        'pluginOptions' => [
            'depends' => ['cus-id','subcust-id'],
            'placeholder' => 'Select your current Phase',
            'url' => Url::to(['/project/phases']),
             'loadingText' => 'Loading quotations...',
             'allowClear' => true,
        ]
    ]); ?>

    <?= $form->field($model, 'name')->textInput() ?>

    <?= $form->field($model, 'description')->textInput(['maxlength' => true]) ?>

    <div class="row">
        <div class="col-md-6"> <?= $form->field($model, 'start_date')->input('date') ?></div>
        <div class="col-md-6"> <?= $form->field($model, 'end_date')->input('date') ?> </div>
    </div>

    <?php if ($isUpdate) : ?>
    <?= $form->field($model, 'status')->dropDownList(
            ArrayHelper::map(ProjectStatus::cases(), 'value', function ($row) {
                return Inflector::titleize($row->value);
            }),
        ) ?>
    <?php endif ?>


    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>


</div>
