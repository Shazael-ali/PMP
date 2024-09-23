<?php

use app\enums\InvoiceStatus;
use app\models\Customer;
use app\models\Invoice;
use kartik\datetime\DateTimePicker;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Inflector;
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
            <div>
                <div class='fs-3 fw-bolder'>Invoice# <?php echo $model->invoice_number ?></div>
            </div>
            <div>
                <?= $form->field($model, 'invoice_date')->widget(DateTimePicker::classname(), [
                    'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
                    'pluginOptions' => [

                        'autoclose' => true,
                        'format' => 'yyyy-MM-dd',

                    ],
                    'options' => [
                    'disabled' => $model->invoice_date ? 'disabled': null,
                    ],
                    'convertFormat' => true,

                ]); ?>
            </div>
            <div>
                <?= $form->field($model, 'terms')->textInput(['disabled' => !empty($model->terms) ? true : false]) ?>
            </div>
            <div>
                <?= $form->field($model, 'due_date')->widget(DateTimePicker::classname(), [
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
        <div class="col-md-6">
            <?= $form->field($model, 'customer_id')->widget(Select2::classname(), [
                'data' => Customer::getCustomers(),
                'language' => 'en',
                'options' => [
                    'placeholder' => 'Select a Customer ...',
                    'id' => 'cus-id'
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'disabled' => !empty($model->customer_id) ? true : false,
                ],
            ]); ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'project_id')->widget(DepDrop::classname(), [
                'type' => DepDrop::TYPE_SELECT2,
                'data' => Invoice::getProjects($model->customer_id),
                'options' => [
                    'id' => 'sub_project',
                    'placeholder' => 'Select a Project...',
                    'disabled' => !empty($model->project_id) ? true : false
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
            <div>
                <p>
                    Sub Total: <span
                        class="sub-total"
                        id="sub-total"
                    ></span>
                </p>
            </div>

                <div class="row">
                    <div class="col-md-6">
                        Discount :
                     </div>
                       <div class="col-md-6">
                        <?= $form->field($model, 'discount')->textInput(['type' => 'number','min'=> '1'])->label(false) ?>
                     </div>
               </div>

            <div>
                <p>
                    TAX: <span
                        class="tax"
                        id="ta_tax"
                    >0.00</span>
                </p>
            </div>
            <div class="border-top">
                <div class="mt-2">
                    Total: <span class="total" id="total">0.00</span>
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
