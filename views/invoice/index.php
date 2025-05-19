<?php
use app\models\Invoice;
use yii\bootstrap5\ButtonDropdown;
use yii\bootstrap5\LinkPager;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\InvoiceSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Invoices';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="invoice-index card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="m-0"><i class="bi bi-receipt me-2"></i><?= Html::encode($this->title) ?></h4>
        <?= Html::a('<i class="bi bi-plus-circle me-1"></i> Create Invoice', ['create'], ['class' => 'btn btn-success']) ?>
    </div>
    
    <div class="card-body">
        <?php Pjax::begin(['id' => 'invoice-grid']); ?>
        
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-striped table-hover'],
            'summary' => '<div class="summary-info mb-3">Showing <b>{begin}-{end}</b> of <b>{totalCount}</b> invoices</div>',
            'options' => ['class' => 'grid-view', 'style' => 'display: flex; flex-direction: column;'],
            'columns' => [
                [
                    'class' => 'yii\grid\SerialColumn',
                    'headerOptions' => ['style' => 'width: 60px;'],
                ],
                [
                    'attribute' => 'invoice_number',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'width: 140px;'],
                    'value' => function($model) {
                        return Html::a(Html::encode($model->invoice_number), ['view', 'id' => $model->id], [
                            'data-pjax' => '0',
                            'class' => 'fw-bold text-decoration-none'
                        ]);
                    },
                ],
                [
                    'attribute' => 'invoice_date',
                    'headerOptions' => ['style' => 'width: 120px;'],
                    'value' => function ($model) {
                        if (!empty($model->invoice_date)) {
                            $date = new DateTime($model->invoice_date);
                            return $date->format('d/m/Y');
                        }
                        return '';
                    },
                ],
                [
                    'attribute' => 'due_date',
                    'headerOptions' => ['style' => 'width: 120px;'],
                    'value' => function ($model) {
                        if (!empty($model->due_date)) {
                            $date = new DateTime($model->due_date);
                            return $date->format('d/m/Y');
                        }
                        return '';
                    },
                ],
                [
                    'attribute' => 'customer_id',
                    'value' => 'customer.name',
                    'headerOptions' => ['style' => 'width: 160px;'],
                ],
                [
                    'attribute' => 'project_id',
                    'value' => 'project.name',
                    'headerOptions' => ['style' => 'width: 160px;'],
                ],
                [
                    'attribute' => 'total_amount',
                    'format' => ['decimal', 1],
                    'label' => 'Total Amount',
                    'headerOptions' => ['style' => 'width: 120px;'],
                    'contentOptions' => ['class' => 'text-end'],
                ],
                [
                    'attribute' => 'po',
                    'headerOptions' => ['style' => 'width: 80px;'],
                ],
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'width: 100px;'],
                    'value' => function ($model) {
                        $statusClasses = [
                            'paid' => 'success',
                            'pending' => 'warning',
                            'overdue' => 'danger',
                            'cancelled' => 'secondary',
                            'draft' => 'info',
                        ];
                        $statusClass = $statusClasses[strtolower($model->status)] ?? 'primary';
                        return '<span class="badge bg-' . $statusClass . ' p-2">' . 
                               Html::encode($model->status) . '</span>';
                    }
                ],
                [
                    'header' => '',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'width: 80px;'],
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
                                    ['label' => '<i class="bi bi-printer me-2"></i> Print', 'url' => Url::to(['print', 'id' => $model->id])],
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
            'pager' => [
                'class' => LinkPager::class,
                'options' => ['class' => 'pagination justify-content-center'],
                'maxButtonCount' => 5,
                'firstPageLabel' => '<i class="bi bi-chevron-double-left"></i>',
                'lastPageLabel' => '<i class="bi bi-chevron-double-right"></i>',
                'prevPageLabel' => '<i class="bi bi-chevron-left"></i>',
                'nextPageLabel' => '<i class="bi bi-chevron-right"></i>',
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