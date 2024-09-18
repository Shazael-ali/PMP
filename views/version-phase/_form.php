<?php

use app\enums\ContentStatus;
use app\models\Phase;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Inflector;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\VersionPhase $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="version-phase-form">

    <?php $form = ActiveForm::begin(); ?>


     <?= $form->field($model, 'phase_id')->widget(Select2::classname(), [
        'data' => ArrayHelper::map(Phase::find()->where(['status' => ContentStatus::ACTIVE])->all(), 'id', 'name'),
        'language' => 'en',
        'options' => ['placeholder' => 'Select Your Phase ...'],
        'pluginOptions' => [
            'allowClear' => true,
            'disabled' => !empty($model->phase_id) ? true : false,
        ],
        ]); ?>

      <?php if ($isUpdate) : ?>

             <?= $form->field($model, 'status')->dropDownList(
              ArrayHelper::map(ContentStatus::cases(), 'value', function ($row) {
                  return Inflector::titleize($row->value);
            }),
           ) ?>

     <?php endif ?>

    <?= $form->field($model, 'duration')->textInput() ?>





    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
