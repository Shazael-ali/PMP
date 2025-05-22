<?php

use app\models\ProjectHistorySearch;
use app\models\ProjectServiceSearch;
use yii\bootstrap5\LinkPager;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\web\YiiAsset;
use yii\widgets\DetailView;
use yii\widgets\Pjax;

Pjax::begin([
    'id' => 'grid-pjax',
    'timeout' => 10000,
    'enablePushState' => false, 
]);

$this->title = $model->name;
$customer = yii::$app->request->get('customer');
if ($customer) {
    $this->params['breadcrumbs'][] = ['label' => 'Customer (' . $model->customer->name . ')', 'url' => ['..\customer\view', 'id' => $model->customer->id]];
} else {
    $this->params['breadcrumbs'][] = ['label' => 'Projects', 'url' => ['index']];
}

$this->params['breadcrumbs'][] = 'Project : ' . $this->title;
YiiAsset::register($this);
?>

<div class="project-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p class="text-end">
        <?= Html::a(Yii::t('app', 'Convert to invoice'), ['invoice/create', 'id' => $model->id, 'customer' => $customer], ['class' => 'btn btn-success']) ?>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id, 'customer' => $customer], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id, 'customer' => $customer], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ]
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'customer.name',
            'quotation.curn_reference',
            'name',
            'curn_phase',
            'description',
            'start_date',
            'end_date',
            'status',
            [
                'attribute' => 'created_at',
                'value' => function ($model) {
                    if (!empty($model->created_at)) {
                        $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
                        return $datetime ? $datetime->format('Y-m-d H:i:s') : '';
                    }
                    return '';
                },
            ],
            [
                'attribute' => 'updated_at',
                'value' => function ($model) {
                    if (!empty($model->updated_at)) {
                        $datetime = DateTime::createFromFormat('YmdHis', $model->updated_at);
                        return $datetime ? $datetime->format('Y-m-d H:i:s') : '';
                    }
                },
            ],
            'created_by',
            'updated_by',
        ],
    ]) ?>
</div>
<div>
    <div class="project-view my-5">
        <?php
        $searchModel = new ProjectHistorySearch();
        $dataProvider = $searchModel->searchByOneProject(Yii::$app->request->queryParams, $model->id);
        ?>
        <div class="col-md-12">
            <h2> 
                <i class="bi bi-folder2-open text-info"></i> 
                History : <?= $this->title ?> (<?= $model->quotation->curn_reference ?>)
            </h2>

            <div>
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'pager' => [
                        'class' => LinkPager::class,
                    ],
                    'columns' => [
                        'id',

                        // [
                        //    'attribute'=>'project_id' ,
                        //    'value' => 'project.quotation.curn_reference'
                        // ],

                        'phase',
                        'status',
                        [
                            'attribute' => 'created_at',
                            'value' => function ($model) {
                                $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
                                return $datetime->format('Y-m-d H:i:s');
                            },
                        ],
                        'created_by',
                        [
                            'header' => '',
                            'format' => 'raw',
                            'value' => function ($model) {

                                return Html::a('View History', ['project-history/view', 'id' => $model->id, 'project' => $model->project_id, 'customer' => $model->project->customer->id], ['class' => 'btn btn-success']);
                            },
                        ],


                    ],
                    'options' => [
                        'style' => 'overflow : visible ;'
                    ]
                ]);
                ?>
            </div>
        </div>
    </div>

    <div class="project-view my-5">
        <?php
           $searchModel = new ProjectServiceSearch();
           $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $model->id);
        ?>
        <div class="col-md-12">
            <h2> 
                <i class="bi bi-sliders2 text-info"></i> 
                Services: <?= $this->title ?> (<?= $model->quotation->curn_reference ?>)
            </h2>
            <div class='pull-right'>
                <p>
                    <?= Html::a(
                        'Create Service',
                        ['/project-service/create', 'project' => $model->id],
                        ['class' => 'btn btn-primary']
                    ) ?>
                </p>
            </div>
            <div>
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'pager' => [
                        'class' => LinkPager::class,
                    ],
                    'columns' => [

                        'id',
                        [
                            'attribute' => 'service_id',
                            'value' => 'service.name'
                        ],

                        [
                            'attribute' => 'price',
                            'format' => ['decimal', 0],
                            'value' => 'price',
                        ],
                        [
                            'attribute' => 'currency_id',
                            'value' => 'currency.name'
                        ],
                        'duration',
                        'status',
                        [
                            'header' => '',
                            'format' => 'raw',
                            'value' => function ($dataProvider) {
                                $dropdownButton = '
                                <button class="btn btn-outline-secondary btn-sm small-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Action
                                </button>';
                                
                                return '<div class="dropdown">' . $dropdownButton . 
                                    \yii\bootstrap5\Nav::widget([
                                        'options' => ['class' => 'dropdown-menu dropdown-menu-end'],
                                        'encodeLabels' => false,
                                        'items' => [
                                            ['label' => 'View', 'url' => ['/project-service/view', 'id' => $dataProvider->id, 'project' => $dataProvider->project->id]],
                                            ['label' => 'Update', 'url' => ['/project-service/update', 'id' => $dataProvider->id, 'project' => $dataProvider->project->id]],
                                            ['label' => 'Cancel', 'url' => ['/project-service/cancel', 'id' => $dataProvider->id, 'project' => $dataProvider->project->id]]
                                        ],
                                    ]) . '</div>';
                            }
                        ]
                    ],
                    'options' => [
                        'style' => 'overflow : visible ; '
                    ]
                ]);
                Pjax::end();
                ?>
            </div>
        </div>
    </div>
</div>