<?php

use app\models\Customer;
use yii\bootstrap5\ButtonDropdown;
use yii\bootstrap5\LinkPager;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Customers';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="customer-index card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="m-0"><i class="bi bi-people me-2"></i><?= Html::encode($this->title) ?></h4>
        <?= Html::a('<i class="bi bi-plus-circle me-1"></i> Create Customer', ['create'], ['class' => 'btn btn-success']) ?>
    </div>

    <div class="card-body">
        <?php Pjax::begin(['id' => 'customer-grid']); ?>

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-striped table-hover'],
            'summary' => '<div class="summary-info mb-3">Showing <b>{begin}-{end}</b> of <b>{totalCount}</b> customers</div>',
            'options' => ['class' => 'grid-view', 'style' => 'display: flex; flex-direction: column ;'],
            'pager' => [
                'class' => LinkPager::class,
                'options' => ['class' => 'pagination justify-content-center'],
                'maxButtonCount' => 5,
                'firstPageLabel' => '<i class="bi bi-chevron-double-left"></i>',
                'lastPageLabel' => '<i class="bi bi-chevron-double-right"></i>',
                'prevPageLabel' => '<i class="bi bi-chevron-left"></i>',
                'nextPageLabel' => '<i class="bi bi-chevron-right"></i>',
            ],
            'columns' => [
                [
                    'attribute' => 'id',
                    'headerOptions' => ['style' => 'width: 60px;'],
                ],
                [
                    'attribute' => 'name',
                    'format' => 'raw',
                    'value' => function ($model) {
                        return Html::a(Html::encode($model->name), ['view', 'id' => $model->id], [
                            'data-pjax' => '0',
                            'class' => 'fw-bold text-decoration-none'
                        ]);
                    },
                ],
                [
                    'attribute' => 'business_id',
                    'value' => 'business.name',
                    'headerOptions' => ['style' => 'width: 160px;'],
                ],
                [
                    'attribute' => 'code',
                    'headerOptions' => ['style' => 'width: 100px;'],
                ],
                [
                    'attribute' => 'lead',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'width: 80px;'],
                    'contentOptions' => ['class' => 'text-center'],
                    'value' => function ($model) {
                        return '<div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" ' . ($model->lead == 1 ? 'checked' : '') . ' disabled>
                                </div>';
                    }
                ],
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'width: 120px;'],
                    'value' => function ($model) {
                        $statusClasses = [
                            'active' => 'success',
                            'deleted' => 'danger',
                            'inactive' => 'warning',
                        ];
                        $statusClass = $statusClasses[$model->status] ?? 'secondary';
                        return '<span class="badge bg-' . $statusClass . ' p-2">' .
                            Html::encode($model->status) . '</span>';
                    }
                ],
                [
                    'header' => '',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'width: 100px;'],
                    'contentOptions' => ['class' => 'text-end'],
                    'value' => function ($model) {
                        return ButtonDropdown::widget([
                            'label' => '<i class="bi bi-three-dots-vertical"></i>',
                            'encodeLabel' => false,
                            'buttonOptions' => ['class' => 'btn btn-outline-secondary btn-sm'],
                            'dropdown' => [
                                'items' => [
                                    ['label' => '<i class="bi bi-eye me-2"></i> View', 'url' => Url::to(['view', 'id' => $model->id])],
                                    ['label' => '<i class="bi bi-pencil me-2"></i> Update', 'url' => Url::to(['update', 'id' => $model->id])],
                                    ['label' => '<i class="bi bi-trash me-2"></i> Delete', 'url' => Url::to(['delete', 'id' => $model->id]), 'linkOptions' => [
                                        'data' => [
                                            'confirm' => 'Are you sure you want to delete this item?',
                                            'method' => 'post',
                                        ],
                                    ]],
                                    '<div class="dropdown-divider"></div>',
                                    ['label' => '<i class="bi bi-person-lines-fill me-2"></i> Contacts', 'url' => Url::to(['contact/index', 'customer' => $model->id])],
                                    ['label' => '<i class="bi bi-file-earmark-text me-2"></i> Quotations', 'url' => Url::to(['quotation/index', 'customer' => $model->id])],
                                    ['label' => '<i class="bi bi-kanban me-2"></i> Projects', 'url' => Url::to(['project/index', 'customer' => $model->id]), 'visible' => $model->lead === 0]
                                ],
                                'encodeLabels' => false,
                                'options' => ['class' => 'dropdown-menu dropdown-menu-end'],
                            ],
                            'options' => [
                                'class' => 'action-button',
                                'onclick' => 'redirectDropdown(event)',
                            ],
                        ]);
                    },
                ],
            ],
        ]); ?>

        <?php Pjax::end(); ?>
    </div>
</div>

<?php
$this->registerJs("
function redirectDropdown(event) {
    event.stopPropagation();
}
", \yii\web\View::POS_HEAD);
?>