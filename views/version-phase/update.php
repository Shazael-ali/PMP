<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\VersionPhase $model */

$this->title = 'Update Version Phase: ' . $model->phase->name;
$this->params['breadcrumbs'][] = ['label' => 'Version ('.$model->version->reference.')', 'url' => ['../version/view' ,'id'=>$model->version->id,'quotation'=>$model->version->quotation_id]];
$this->params['breadcrumbs'][] = ['label' => $model->phase->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="version-phase-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'isUpdate' => true
    ]) ?>

</div>
