<?php

use app\enums\ContentStatus;
use app\enums\QuotationStatus;
use app\models\Quotation;
use app\models\VersionPhaseSearch;
use app\models\VersionSearch;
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
/** @var app\models\Quotation $model */

$this->title = $model->customer->name;
$customer = yii::$app->request->get('customer');
if ($customer) {
    $this->params['breadcrumbs'][] = ['label' => 'Customer ( ' . $this->title . ' )', 'url' => ['../customer/view', 'id' => $model->customer->id]];
    $this->params['breadcrumbs'][] = ['label' => 'Quotations', 'url' => ['index', 'customer' => $customer]];
} else {
    $this->params['breadcrumbs'][] = ['label' => 'Quotations', 'url' => ['index']];
}

$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

?>
<?php Pjax::begin([
    'id' => 'grid-pjax',
    'timeout' => 10000,
    'enablePushState' => false,

]); ?>
<div class="quotation-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p class="text-end">
        <?= Html::a('Create The Project', ['/project/create', 'id' => $model->id, 'customer' => $customer], ['class' => 'btn btn-success']) ?>
        <?= Html::a('Update', ['update', 'id' => $model->id, 'customer' => $customer], ['class' => 'btn btn-primary']) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'customer.name',
            'quotationType.name',
            [
                'attribute' => 'status',
                'contentOptions' => [
                    'style' => 'color: #2838EC; font-weight: bold;',
                ],
            ],
            [
                'attribute' => 'curn_reference',
                'contentOptions' => [
                    'style' => 'color: #2838EC; font-weight: bold;',
                ],
            ],
            [
                'attribute' => 'amount',
                'format' => ['decimal', 0],
                'label' => 'Amount',
                'contentOptions' => [
                    'style' => 'color: #2838EC; font-weight: bold;',
                ],
            ],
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
                        $datetime = DateTime::createFromFormat('YmdHis', $model->updated_at);
                        return $datetime ? $datetime->format('Y-m-d H:i:s') : '';
                    }
                    return '';
                },
            ],
            'created_by',
            'updated_by',
        ],
    ]) ?>

    <div class="contact-view my-5">
        <?php
        $dataProvider = new ArrayDataProvider([
            'allModels' => $model->versions,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'attributes' => [
                    'id',
                    'reference',
                    'duration',
                    'amount',
                    'currency.name',
                    'description',
                    'Quotation',
                    'status'

                ]
            ],
        ]);
        ?>
        <div class="col-md-12">
            <h2>
                <i class="bi bi-journal-bookmark text-info"></i>
                Versions : <?= $this->title ?>
            </h2>
            <?php if (!$model->LatestVersion || $model->LatestVersion->status !== 'accepted'): ?>
                <div class='pull-right mb-2'>
                    <?= Html::a(
                        'Create Version',
                        ['/version/create', 'quotation' => $model->id, 'customer' => $model->customer_id],
                        ['class' => 'btn btn-primary']
                    ) ?>
                </div>
            <?php endif ?>
            <div>
                <?php
                $searchModel = new VersionSearch();
                $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $model->id);
                ?>
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'pager' => [
                        'class' => LinkPager::class,
                    ],
                    'columns' => [

                        'reference',
                        [
                            'attribute' => 'duration',
                            'label' => 'Duration (Weeks)',

                        ],
                        [
                            'attribute' => 'amount',
                            'format' => ['decimal', 0],
                            'label' => 'Amount',
                        ],

                        [
                            'attribute' => 'currency_id',
                            'label' => 'Currency',
                            'value' => 'currency.name',
                        ],
                        'description',
                        [
                            'attribute' => 'quotation_id',
                            'label' => 'PDF',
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
                            'header' => '',
                            'format' => 'raw',
                            'value' => function ($model) {

                                return Html::a('Details', ['/version/view', 'id' => $model->id, 'quotation' => $model->quotation_id], ['class' => 'btn btn-primary']);
                            },
                        ],
                        [
                            'header' => '',
                            'format' => 'raw',
                            'value' => function ($model) {
                                // if ($model->status === 'pending') {
                                    $dropdownButton = '
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Change Status
                                    </button>';

                                    return '<div class="dropdown">' . $dropdownButton .
                                        Nav::widget([
                                            'options' => ['class' => 'dropdown-menu dropdown-menu-end'],
                                            'encodeLabels' => false,
                                            'items' => [
                                                [
                                                    'label' => 'Accepted',
                                                    'url' => [
                                                        '/version/update',
                                                        'id' => $model->id,
                                                        'quotation' => $model->quotation_id,
                                                        'customer' => $model->quotation->customer->id,
                                                        'status' => 'accepted'
                                                    ]
                                                ],
                                                [
                                                    'label' => 'Rejected',
                                                    'url' => [
                                                        '/version/update',
                                                        'id' => $model->id,
                                                        'quotation' => $model->quotation_id,
                                                        'customer' => $model->quotation->customer->id,
                                                        'status' => 'rejected'
                                                    ]
                                                ],
                                                [
                                                    'label' => 'Draft',
                                                    'url' => [
                                                        '/version/update',
                                                        'id' => $model->id,
                                                        'quotation' => $model->quotation_id,
                                                        'customer' => $model->quotation->customer->id,
                                                        'status' => 'draft'
                                                    ]
                                                ],
                                                [
                                                    'label' => 'Sent',
                                                    'url' => [
                                                        '/version/update',
                                                        'id' => $model->id,
                                                        'quotation' => $model->quotation_id,
                                                        'customer' => $model->quotation->customer->id,
                                                        'status' => 'sent'
                                                    ]
                                                ],
                                            ],
                                        ]) . '</div>';
                                // } else {
                                //     return '';
                                // }
                            },
                        ],
                    ],
                    'options' => [
                        'style' => 'overflow-x: visible;',
                    ],
                ]); ?>
            </div>
        </div>
    </div>


    <?php if ($model->LatestVersion) : ?>
        <?php if (!$model->LatestVersion || $model->LatestVersion->status == 'accepted'): ?>

            <div class="Phases-view my-5">

                <div class="col-md-12">
                    <h2> <i class="bi bi-list-check text-info"></i> Versions Phases : <?= $this->title ?>
                        <?php if ($model->curn_reference): ?>
                            <span class="text-warning fst-italic fs-5">(<?= $model->curn_reference ?>)</span>
                        <?php endif; ?>
                    </h2>
                    <?php
                    $searchModel = new VersionPhaseSearch();
                    $dataProvider = $searchModel->searchbyQuotation(Yii::$app->request->queryParams, $model->id);
                    ?>
                    <div>

                        <?= GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
                            'columns' => [

                                [
                                    'attribute' => 'phase_id',
                                    'value' => 'phase.name',
                                    'label' => 'Phase Name'
                                ],
                                [
                                    'attribute' => 'duration',
                                    'label' => 'Duration (Weeks)'
                                ],

                                'created_at',
                                'status'

                            ],
                        ]); ?>

                    </div>

                </div>


            </div>
        <?php endif ?>
    <?php endif ?>
</div>


<?php pjax::end(); ?>