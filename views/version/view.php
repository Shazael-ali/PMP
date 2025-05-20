<?php

use app\models\Version;
use app\models\VersionPhaseSearch;
use PhpParser\Node\Stmt\Label;
use yii\bootstrap5\ButtonDropdown;
use yii\bootstrap5\LinkPager;
use yii\bootstrap5\Nav;
use yii\data\ArrayDataProvider;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\Version $model */

$this->title = $model->reference;

$this->params['breadcrumbs'][] = ['label' => $model->quotation->customer->name, 'url' => ['..\customer\view', 'id' => $model->quotation->customer->id]];
$this->params['breadcrumbs'][] = ['label' => 'Quotation (' . $model->quotation->customer->name . ')', 'url' => ['../quotation/view', 'id' => $model->quotation->id, 'customer' => $model->quotation->customer->id]];


$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<?php Pjax::begin([
    'id' => 'grid-pjax',
    'timeout' => 10000,
    'enablePushState' => false,

]); ?>
<div class="version-view">

    <h1><?= Html::encode($model->quotation->customer->name . ' ( ' . $model->reference . ' )') ?></h1>

    <p class="text-end">
        <?php if ($model->status === 'accepted') : ?>
            <?= Html::a('Create the project', ['/project/create'], [
                'class' => 'btn btn-success',
                'data' => [
                    'method' => 'post',
                ],
            ]) ?>
            <!--<?= Html::a('Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) ?>-->
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'currency.name',
            'reference',
            'duration',

            [
                'attribute' => 'amount',
                'format' => 'decimal'
            ],
            'description',
            [
                'attribute' => 'Quotation',
                'format' => 'raw',
                'value' => function ($model) {
                    if ($model->pdf_file) {
                        $url = $model->pdf_file;
                        return Html::a('<div class="pdf_image"></div>', $url, ['target' => '_blank', 'data-pjax' => '0']);
                    }
                    return '';
                },
            ],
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
                    if (!empty($model->update_at)) {
                        $datetime = DateTime::createFromFormat('YmdHis', $model->update_at);
                        return $datetime ? $datetime->format('Y-m-d H:i:s') : '';
                    }
                },
            ],
            'created_by',
            'updated_by',
        ],
    ]) ?>

    <div class="contact-view">
        <?php
        $dataProvider = new ArrayDataProvider([
            'allModels' => $model->versionPhases,
            'pagination' => [
                'pageSize' => 5,
            ],
            'sort' => [
                'attributes' => [
                    'id',
                    'phase.name',
                    'duration',
                    'created_at',
                    'status'
                ]
            ]
        ]);
        ?>
        <div class="col-md-12">
            <h2> <i class="bi bi-journal-bookmark text-info"></i>
                Phases : <?= $model->quotation->customer->name . ' ( ' . $model->reference . ' )' ?> </h2>
            <div class='pull-right'>
                <?= Html::a(
                    'Create Phases',
                    ['/version-phase/create', 'version' => $model->id],
                    ['class' => 'btn btn-primary']
                ) ?>
            </div>
            <div>
                <?php
                $searchModel = new VersionPhaseSearch();
                $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $model->id);

                ?>
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'pager' => [
                        'class' => LinkPager::class,
                    ],
                    'options' => [
                        'style' => 'overflow-x: visible;',
                    ],
                    'columns' => [
                        // 'id',
                        // 'phase.name',
                        [
                            'attribute' => 'phase_id',
                            'value' => 'phase.name'
                        ],
                        [
                            'attribute' => 'duration',
                            'label' => 'Duration (Weeks) '
                        ],
                        [
                            'attribute' => 'created_at',
                            'value' => function ($model) {
                                $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
                                return $datetime->format('Y-m-d H:i:s');
                            },
                        ],
                        'status',
                        [
                            'header' => '',
                            'format' => 'raw',
                            'value' => function ($dataProvider) {
                                $dropdownButton = '
                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Action
                                </button>';
                                
                                return '<div class="dropdown">' . $dropdownButton . 
                                    Nav::widget([
                                        'options' => ['class' => 'dropdown-menu dropdown-menu-end'],
                                        'encodeLabels' => false,
                                        'items' => [
                                            [
                                                'label' => '<i class="bi bi-eye me-2"></i> View', 
                                                'url' => ['version-phase/view', 'id' => $dataProvider->id]
                                            ],
                                            [
                                                'label' => '<i class="bi bi-pencil me-2"></i> Update', 
                                                'url' => ['version-phase/update', 'id' => $dataProvider->id]
                                            ],
                                            [
                                                'label' => '<i class="bi bi-trash me-2"></i> Delete', 
                                                'url' => ['version-phase/delete', 'id' => $dataProvider->id],
                                                'linkOptions' => [
                                                    'data' => [
                                                        'confirm' => 'Are you sure you want to delete this item?',
                                                        'method' => 'post',
                                                    ],
                                                ]
                                            ],
                                        ],
                                    ]) . '</div>';
                            },
                        ],
                    ],
                ]); ?>
            </div>

        </div>


    </div>


</div>
<?php pjax::end(); ?>