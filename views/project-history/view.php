<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\ProjectHistory $model */

$this->title = $model->project->name;
$this->params['breadcrumbs'][] = ['label' => 'Project Histories', 'url' => ['index','project'=>$model->project->id,'customer'=>$model->project->customer->id]];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="project-history-view">

    <h1><?= Html::encode($this->title) ?></h1>



    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [

            'project.name',
            'project.quotation.curn_reference',
            'phase',
            'status',
            'project.description',
              [
              'attribute' => 'created_at',
              'value' => function ($model) {
              if(!empty($model->created_at)){
                $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
                return $datetime?$datetime->format('Y-m-d H:i:s'):'';
              }return '';
              },
              ],
            'created_by',

        ],
    ]) ?>

</div>
