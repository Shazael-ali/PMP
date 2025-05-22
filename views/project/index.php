<?php
use yii\bootstrap5\ButtonDropdown;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap5\LinkPager;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\ProjectSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Projects');
$customer = yii::$app->request->get('customer');
if ($customer) {
    $this->params['breadcrumbs'][] = ['label' => 'Customers', 'url' => ['../customer/index']];
}
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="project-index card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="m-0"><i class="bi bi-kanban me-2"></i><?= Html::encode($this->title) ?></h4>
        <?= Html::a('<i class="bi bi-plus-circle me-1"></i> Create Project', ['create', 'customer' => yii::$app->request->get('customer')], ['class' => 'btn btn-success']) ?>
    </div>
    
    <div class="card-body">
        <?php Pjax::begin([
            'id' => 'grid-pjax',
            'timeout' => 10000,
            'enablePushState' => true, // Disable browser URL change
        ]); ?>
        
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-striped table-hover'],
            'summary' => '<div class="summary-info mb-3">Showing <b>{begin}-{end}</b> of <b>{totalCount}</b> projects</div>',
            'options' => ['class' => 'grid-view', 'style' => 'display: flex; flex-direction: column; overflow: visible;'],
            'columns' => [
                [
                    'attribute' => 'id',
                    'headerOptions' => ['style' => 'width: 60px;'],
                    'contentOptions' => ['class' => 'text-center'],
                    'label' => 'ID',
                    'encodeLabel' => false,
                ],
                [
                    'attribute' => 'customer_id',
                    'value' => 'customer.name',
                    'headerOptions' => ['style' => 'width: 160px;'],
                ],
                [
                    'attribute' => 'quotation_id',
                    'value' => 'quotation.curn_reference',
                    'headerOptions' => ['style' => 'width: 140px;'],
                ],
                [
                    'attribute' => 'name',
                    'format' => 'raw',
                    'value' => function($model) use ($customer) {
                        return Html::a(Html::encode($model->name), ['view', 'id' => $model->id, 'customer' => $customer], [
                            'data-pjax' => '0',
                            'class' => 'fw-bold text-decoration-none'
                        ]);
                    },
                ],
                [
                    'attribute' => 'description',
                    'format' => 'ntext',
                    'contentOptions' => ['class' => 'text-truncate', 'style' => 'max-width: 200px;'],
                ],
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'width: 100px;'],
                    'value' => function ($model) {
                        $statusClasses = [
                            'active' => 'success',
                            'completed' => 'primary',
                            'on hold' => 'warning',
                            'cancelled' => 'danger',
                            'pending' => 'info',
                        ];
                        $statusClass = $statusClasses[strtolower($model->status)] ?? 'secondary';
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
                        $customer = Yii::$app->request->get('customer');
                        $dropdownButton = '
                        <button class="btn btn-outline-secondary btn-sm small-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>';
                        
                        return '<div class="dropdown">' . $dropdownButton . 
                            \yii\bootstrap5\Nav::widget([
                                'options' => ['class' => 'dropdown-menu dropdown-menu-end'],
                                'encodeLabels' => false,
                                'items' => [
                                    ['label' => '<i class="bi bi-eye me-2"></i> View', 'url' => ['view', 'id' => $model->id, 'customer' => $customer]],
                                    ['label' => '<i class="bi bi-pencil me-2"></i> Update', 'url' => ['update', 'id' => $model->id, 'customer' => $customer]],
                                    ['label' => '<i class="bi bi-trash me-2"></i> Delete', 'url' => ['delete', 'id' => $model->id, 'customer' => $customer], 
                                        'linkOptions' => [
                                            'data' => [
                                                'confirm' => 'Are you sure you want to delete this item?',
                                                'method' => 'post',
                                            ],
                                        ]
                                    ],
                                    '<div class="dropdown-divider"></div>',
                                    ['label' => '<i class="bi bi-gear-wide-connected me-2"></i> Services', 'url' => ['project-service/index', 'project' => $model->id]],
                                ],
                            ]) . '</div>';
                    }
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
            ]
        ]); ?>
        
        <?php Pjax::end(); ?>
    </div>
</div>