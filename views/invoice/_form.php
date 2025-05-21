<?php

use app\enums\ContentStatus;
use app\enums\DiscountRate;
use app\enums\InvoiceStatus;
use app\models\Customer;
use app\models\Invoice;
use app\models\InvoiceSource;
use kartik\date\DatePicker;
use kartik\datetime\DateTimePicker;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Inflector;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Invoice $model */
/** @var yii\widgets\ActiveForm $form */

?>

<div class="invoice-form">

    <?php $form = ActiveForm::begin(); ?>
    <div class='row pull-right'>
        <div class='col-lg-3 '>
            <div class="row">
                <div class='col-md-4 fs-3 fw-bolder'>Invoice# </div>
                <div class='col-md-1'></div>
                <div class='col-md-7'><?= $form->field($model, 'invoice_number')->textInput()->label(false) ?></div>
            </div>
            <div>
                <?= $form->field($model, 'invoice_date')->widget(DatePicker::classname(), [
                    'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
                    'pluginOptions' => [

                        'autoclose' => true,
                        'format' => 'yyyy-MM-dd',

                    ],
                    'options' => [
                        // 'disabled' => $model->invoice_date ? 'disabled': null,
                    ],
                    'convertFormat' => true,


                ]); ?>

            </div>
            <div>
                <?= $form->field($model, 'terms')->textInput() ?>
            </div>
            <div>
                <?= $form->field($model, 'due_date')->widget(DatePicker::classname(), [
                    'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
                    'convertFormat' => true,
                    'options' => [
                        // 'disabled' => true,

                    ],
                    'pluginOptions' => [

                        'format' => 'yyyy-MM-dd',

                    ]
                ]); ?>
            </div>
            <div>
                <?= $form->field($model, 'po')->textInput(['maxlength' => true]) ?>
            </div>

        </div>
    </div>
    <div class="row">
        <div class="col-lg-3">
            <?= $form->field($model, 'invoice_source_id')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(InvoiceSource::find()->where(['status' => ContentStatus::ACTIVE])->all(), 'id', 'name'),
                'language' => 'en',
                'options' => [
                    'placeholder' => 'Select a source ...',
                    'id' => 'source-id'
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    //'disabled' => !empty($model->invoice_source_id) ? true : false,
                ],
            ]); ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">

            <?= $form->field($model, 'customer_id')->widget(DepDrop::classname(), [
                'type' => DepDrop::TYPE_SELECT2,
                'data' => Customer::getCustomers(),
                'options' => [
                    'id' => 'cus-id',
                    'placeholder' => 'Select a customer...',
                    //'disabled' => !empty($model->customer_id) ? true : false
                ],
                'pluginOptions' => [
                    'depends' => ['source-id'],
                    'url' => Url::to(['/invoice/customer-filter']),
                    'loadingText' => 'Loading customer...',
                    'allowClear' => true,

                ],
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'project_id')->widget(DepDrop::classname(), [
                'type' => DepDrop::TYPE_SELECT2,
                'data' => Invoice::getProjects($model->customer_id),
                'options' => [
                    'id' => 'sub_project',
                    'placeholder' => 'Select a Project...',
                    //'disabled' => !empty($model->project_id) ? true : false
                ],
                'pluginOptions' => [
                    'depends' => ['cus-id'],
                    'url' => Url::to(['/invoice/project-list']),
                    'loadingText' => 'Loading Project...',
                    'allowClear' => true,

                ],
            ]) ?>

        </div>
    </div>



    <div id="services-container">

    </div>


    <div class='row'>
        <div class="col-md-5">
            <?= $form->field($model, 'note')->textarea() ?>
        </div>
        <div class="col-md-7">
            <div class="bg-white rounded p-4 mt-4">
                <div class="row">
                    <div class="col-md-6"> Sub Total: </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'sub_total', ['template' => '{input}'])->textInput([
                            'readonly' => true,
                            'class' => 'invoice_Subtotal hidden_inputs text-warning fw-bold fst-italic',
                            'id' => "sub-total",
                            'value' => !empty($model->sub_total) ? number_format($model->sub_total) : 0.0, // assuming you want to display the current value
                        ])->label(false); ?>
                    </div>

                    </p>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        Discount :
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex">
                            <?= $form->field($model, 'discount')->textInput([
                                'oninput' => 'positiveNumber(this);updateTotalAmount();',
                                'type' => 'number',
                                'class' => 'invoice_discount form-control',
                                'placeholder' => 'only positive number',
                                'min' => '0',
                                'step' => 'any'
                            ])->label(false) ?>
                            <select
                                class="form-select ms-1 unit"
                                name="Invoice[discount_rate]"
                                style="width: 75px; height:fit-content;"
                                onchange="updateTotalAmount()">
                                <?php
                                $SelectedDiscountRate = $model->discount_rate ?? '%';
                                foreach (DiscountRate::cases() as $rate): ?>
                                    <option
                                        value="<?= $rate->value ?>"
                                        <?= ($SelectedDiscountRate == $rate->value) ? 'selected' : '' ?>>
                                        <?= $rate->value ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6"> TAX: </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'tax', ['template' => '{input}'])->textInput([
                            'readonly' => true,
                            'class' => 'invoice_tax hidden_inputs text-warning fw-bold fst-italic',
                            'id' => 'ta_tax',
                            'value' => !empty($model->tax) ? number_format($model->tax) : 0.0, // assuming you want to display the current value
                        ])->label(false); ?>
                    </div>

                </div>
                <div class=" border-top">
                    <div class="row mt-2">
                        <div class="col-md-6"> Total: </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'total_amount', ['template' => '{input}'])->textInput([
                                'readonly' => true,
                                'class' => 'invoice_total hidden_inputs text-warning fw-bold fst-italic',
                                'value' => !empty($model->total_amount) ? number_format($model->total_amount) : 0.0, // assuming you want to display the current value
                            ])->label(false); ?>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>


    <?php if ($isUpdate) : ?>
        <?= $form->field($model, 'status')->dropDownList(
            ArrayHelper::map(InvoiceStatus::cases(), 'value', function ($row) {
                return Inflector::titleize($row->value);
            }),
        ) ?>
    <?php endif ?>


    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>