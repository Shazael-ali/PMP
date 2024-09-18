<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ProjectService $model */

$this->title = 'Update Project Service: ('.$model->project->name.')';
$this->params['breadcrumbs'][] = ['label' => $model->project->name, 'url' => ['index','project'=>$model->project->id]];
$this->params['breadcrumbs'][] = ['label' => $model->service->name, 'url' => ['view', 'id' => $model->id ,'project'=>$model->project->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="project-service-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,

        'isUpdate' => true,
    ]) ?>

</div>
