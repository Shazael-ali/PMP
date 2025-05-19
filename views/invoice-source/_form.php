<?php

use app\enums\ContentStatus;
use app\models\Country;
use kartik\file\FileInput as FileFileInput;
use kartik\select2\Select2;
use Masterminds\HTML5\Parser\FileInputStream;
use yii\helpers\ArrayHelper;

use yii\helpers\Inflector;
use yii\widgets\ActiveForm;

use kartik\file\FileInput;
use yii\helpers\Url;
use yii\helpers\Html;


/** @var yii\web\View $this */
/** @var app\models\InvoiceSource $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="invoice-source-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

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

            <?= $form->field($model, 'tax')->textInput(['type' => 'number', 'min' => '0', 'placeholder' => 'type only positive number']) ?>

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
        <div class='col-md-6'>

            <?= $form->field($model, 'image')->widget(FileInput::classname(), [
                'options' => ['accept' => 'image', 'multiple' => false], // You can restrict the file type
                'pluginOptions' => [
                    'initialPreview' => [
                        // Display the old file when updating
                        $model->file_image ? Html::img($model->file_image, ['class' => 'file-preview-image', 'alt' => $model->file_image]) : null,
                    ],
                    'initialCaption' => $model->file_image ? $model->file_image : 'No file selected', // Caption for the preview
                    'overwriteInitial' => true, // Overwrite the initial preview if a new file is uploaded
                    'showPreview' => true,
                    'showRemove' => true,
                    'showCancel' => false,
                    'showUpload' => false, // Disable the upload button as it will be handled by Yii form submission
                    'browseOnZoneClick' => true,
                    'maxFileSize' => 2000, // Max file size in KB
                ],
            ]);
            ?>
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