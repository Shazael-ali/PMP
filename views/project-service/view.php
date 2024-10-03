<?php

use PhpParser\Node\Expr\Empty_;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\ProjectService $model */

$this->title = $model->project->name .' Services';
$this->params['breadcrumbs'][] = ['label' => $model->project->name, 'url' => ['index','project'=>$model->project->id]];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="project-service-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id,'project'=>$model->project->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Cancel', ['cancel', 'id' => $model->id,'project'=>$model->project->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to Cancel this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'project.name',
            'service.name',
           [
           'attribute' => 'price',
           'format' => ['decimal', 0],
           ],
            'duration',
            'status',
            'start_date',
            'next_due_date',
            [
            'attribute' => 'created_at',
            'value' => function ($model) {
            if(!empty($model->created_at)){
                $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
                return $datetime?$datetime->format('Y-m-d H:i:s'): '';
            } return '';
            },
            ],
            [
            'attribute' => 'updated_at',
            'value' => function ($model) {
                if(!empty($model->updated_at)){
                $datetime = DateTime::createFromFormat('YmdHis', $model->updated_at);
                return $datetime?$datetime->format('Y-m-d H:i:s'):'';
                }return '';
            },
            ],
            'created_by',
            'updated_by',
        ],
    ]) ?>

</div>
