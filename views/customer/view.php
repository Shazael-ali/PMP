<?php

use app\enums\ProjectStatus;
use app\models\ContactSearch;
use app\models\ProjectSearch;
use app\models\QuotationSearch;
use yii\bootstrap5\LinkPager;
use yii\bootstrap5\Nav;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\web\YiiAsset;
use yii\widgets\DetailView;
use yii\widgets\Pjax;

Pjax::begin([
    'timeout' => 10000,
    'enablePushState' => false,
]);
   $this->title = $model->name;
   $this->params['breadcrumbs'][] = ['label' => 'Customers', 'url' => ['index']];
   $this->params['breadcrumbs'][] = $this->title;
   YiiAsset::register($this);
?>

<div class="customer-view">
    <h1><?= Html::encode($this->title) ?></h1>
    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <div class='container'>
        <div>
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [

                    'name',
                    'code',

                    [
                        'attribute' => 'Lead',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return Html::checkbox('lead', $model->lead == 1, [
                                'disabled' => true,

                            ]);
                        }
                    ],
                    'status',
                    'business.name',
                    'country.name',
                    [
                        'attribute' => 'created_at',
                        'value' => function ($model) {
                            if (!empty($model->created_at)) {
                                $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
                                return  $datetime->format('Y-m-d H:i:s');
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
                            return '';
                        }
                    ],
                    'created_by',
                    'updated_by',
                ],
            ]) ?>
        </div>

        <div class="contact-view my-5">
            <?php
                $searchModel = new ContactSearch();
                $dataProvider = $searchModel->searchContactByoneCustomer(Yii::$app->request->queryParams, $model->id);
            ?>
            <div class="col-md-12">
                <h2> <i class="bi bi-person-lines-fill text-info"></i> Contacts : <?= $this->title ?></h2>
                <div class='pull-right'>
                    <?= Html::a(
                        'Create Contact',
                        ['/contact/create', 'customer' => $model->id],
                        ['class' => 'btn btn-primary']
                    ) ?>
                </div>
                <div>
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => $searchModel,
                        'pager' => [
                            'class' => LinkPager::class,
                        ],
                        'columns' => [
                            'name',
                            'job_position',
                            'email:email',
                            'phone',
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
                                                ['label' => 'View', 'url' => ['contact/view', 'id' => $dataProvider->id, 'customer' => $dataProvider->customer_id]],
                                                ['label' => 'Update', 'url' => ['contact/update', 'id' => $dataProvider->id, 'customer' => $dataProvider->customer_id]],
                                                ['label' => 'Delete', 'url' => ['contact/delete', 'id' => $dataProvider->id, 'customer' => $dataProvider->customer_id]],
                                            ],
                                        ]) . '</div>';
                                }
                            ],
                        ],
                        'options' => [
                            'style' => 'overflow: visible;'
                        ]
                    ]); ?>
                </div>
            </div>
        </div>

        <div class="quotation-view my-5">
            <div class="col-md-12">
                <h2> <i class="bi bi-journal-bookmark text-info"></i> Quotation : <?= $this->title ?></h2>
                <div class='pull-right mb-2'>
                    <?= Html::a(
                        'Create Quotation',
                        ['/quotation/create', 'customer' => $model->id],
                        ['class' => 'btn btn-primary']
                    ) ?>
                </div>
                <div>
                    <?php
                        $searchModel = new QuotationSearch();
                        $dataProvider = $searchModel->searchQuotationbyCustomer(Yii::$app->request->queryParams, $model->id);
                    ?>
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => $searchModel,
                        'pager' => [
                            'class' => LinkPager::class,
                        ],
                        'columns' => [
                            'id',
                            [
                                'attribute' => 'quotation_type_id',
                                'value' => 'quotationType.name'
                            ],
                            [
                                'attribute' => 'curn_reference',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    return empty($model->curn_reference) ? '<b><i>(Waiting to create a version)</i></b>' : $model->curn_reference;
                                },
                            ],
                            [
                                'attribute' => 'amount',
                                'format' => 'raw',
                                'label' => 'Amount',
                                'value' => function ($model) {
                                    return empty($model->amount) ? '<b><i>(Waiting to create a version)</i></b>' : Yii::$app->formatter->asDecimal($model->amount, 0);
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

                                    $items = [
                                        ['label' => 'View', 'url' => ['quotation/view', 'id' => $dataProvider->id, 'customer' => $dataProvider->customer_id]],
                                    ];

                                    if (empty($dataProvider->curn_reference)) {
                                        $items[] = ['label' => 'Update', 'url' => ['quotation/update', 'id' => $dataProvider->id, 'customer' => $dataProvider->customer_id]];
                                    }

                                    return '<div class="dropdown">' . $dropdownButton .
                                        Nav::widget([
                                            'options' => ['class' => 'dropdown-menu dropdown-menu-end'],
                                            'encodeLabels' => false,
                                            'items' => $items,
                                        ]) . '</div>';
                                }
                            ],
                        ],
                        'options' => [
                            'style' => 'overflow: visible;'
                        ]
                    ]);
                    ?>
                </div>
            </div>
        </div>

        <div class="project-view my-5">
            <?php
                $searchModel = new ProjectSearch();
                $dataProvider = $searchModel->searchbyCustomer(Yii::$app->request->queryParams, $model->id);
            ?>
            <div class="col-md-12">
                <h2> <i class="bi bi-folder2-open text-info"></i> Project : <?= $this->title ?></h2>
                <div class='pull-right mb-2'>
                    <?= Html::a(
                        'Create Project',
                        ['/project/create', 'customer' => $model->id],
                        ['class' => 'btn btn-primary']
                    ) ?>
                </div>
                <div>
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => $searchModel,
                        'columns' => [
                            'id',
                            [
                                'attribute' => 'quotation_id',
                                'value' => 'quotation.curn_reference'
                            ],
                            'name',
                            'curn_phase',
                            [
                                'attribute' => 'created_at',
                                'value' => function ($model) {
                                    $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
                                    return $datetime->format('Y-m-d H:i:s');
                                },
                            ],
                            'created_by',
                            'status',
                            [
                                'header' => '',
                                'format' => 'raw',
                                'value' => function ($dataProvider) {
                                    $dropdownButton = '
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Action
                                    </button>';

                                    $items = [
                                        ['label' => '<i class="bi bi-clock-history text-info"></i> History', 'url' => ['project-history/index', 'project' => $dataProvider->id, 'customer' => $dataProvider->customer->id]],
                                        ['label' => 'View', 'url' => ['project/view', 'id' => $dataProvider->id, 'customer' => $dataProvider->customer_id]],
                                    ];

                                    if ($dataProvider->status !== ProjectStatus::CANCLED->value && $dataProvider->status !== ProjectStatus::CLOSED->value) {
                                        $items[] = ['label' => 'Update', 'url' => ['project/update', 'id' => $dataProvider->id, 'customer' => $dataProvider->customer_id]];
                                        $items[] = ['label' => 'Cancel', 'url' => ['project/delete', 'id' => $dataProvider->id, 'customer' => $dataProvider->customer_id]];
                                    }

                                    return '<div class="dropdown">' . $dropdownButton .
                                        Nav::widget([
                                            'options' => ['class' => 'dropdown-menu dropdown-menu-end'],
                                            'encodeLabels' => false,
                                            'items' => $items,
                                        ]) . '</div>';
                                }
                            ],
                        ],
                        'options' => [
                            'style' => 'overflow: visible;'
                        ]
                    ]); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
Pjax::end(); 
?>