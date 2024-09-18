<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\VersionPhase $model */

$this->title = 'Create Version Phase';
$this->params['breadcrumbs'][] = ['label' => 'Version ('.$model->version->reference.')', 'url' => ['../version/view' ,'id' => $model->version->id,'quotation' => $model->version->quotation_id]];
// $this->params['breadcrumbs'][] = ['label' => 'Version Phases', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="version-phase-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'isUpdate' => false
    ]) ?>

</div>
