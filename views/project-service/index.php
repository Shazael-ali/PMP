<?php

use app\models\ProjectService;
use yii\bootstrap5\Button;
use yii\bootstrap5\ButtonDropdown;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\ProjectServiceSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Services of ('. $details->name.') :';
$this->params['breadcrumbs'][] = ['label' => $details->name, 'url' => ['../project/view','id'=>$details->id]];
$this->params['breadcrumbs'][] = 'Services' ;
?>
<div class="project-service-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create '.$details->name .' Service', ['create', 'project' => yii::$app->request->get('project')], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [


            'id',
            [
                'attribute'=>'project_id',
                'value'=>'project.name'
            ],
            [
                'attribute'=>'service_id',
                'value'=>'service.name'
            ],

            [
                  'attribute' => 'price',
                  'format' => ['decimal', 0],
                  'value' => 'price',
            ],
            [
                'attribute'=> 'currency_id',
                'value'=>'currency.name'
            ],
            'duration',
            'status',
            [
                'header'=>'',
                'format' => 'raw',
                'value'=> function ($dataProvider){
                    return ButtonDropdown::widget([
                        'label' => 'Action',
                        'dropdown' => [
                            'items'=>[
                                 ['label' => 'View', 'url' => Url::to(['view', 'id' => $dataProvider->id,'project'=>$dataProvider->project->id])],
                                 ['label' => 'Update', 'url' => Url::to(['update', 'id' => $dataProvider->id,'project'=>$dataProvider->project->id])],
                                 ['label'=>'Cancel','url' => Url::to(['cancel','id'=>$dataProvider->id,'project'=>$dataProvider->project->id])]
                            ],
                            'options' => ['class' => 'dropdown-menu'],
                        ],
                         'options' => [
                         'class' => ['action-button', 'small-button'],

                         ],
                    ]);

                }
            ]
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
