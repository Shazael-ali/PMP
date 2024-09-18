<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ProjectService $model */

$this->title = 'Create '.$model->project->name.' Service';
$this->params['breadcrumbs'][] = ['label' => $model->project->name, 'url' => ['index','project'=>$model->project_id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="project-service-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'isUpdate' => false,
    ]) ?>

</div>
