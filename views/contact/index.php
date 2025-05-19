<?php
use app\models\contact;
use yii\bootstrap5\ButtonDropdown;
use yii\bootstrap5\LinkPager;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
 
$this->title = 'Contacts';
$customer = yii::$app->request->get('customer');
if ($customer) {
    $this->params['breadcrumbs'][] = ['label' => 'Customers', 'url' => ['../customer/index']];
}
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="contact-index card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="m-0"><i class="bi bi-person-lines-fill me-2"></i><?= Html::encode($this->title) ?></h4>
        <?= Html::a('<i class="bi bi-plus-circle me-1"></i> Create Contact', ['create', 'customer' => yii::$app->request->get('customer')], ['class' => 'btn btn-success']) ?>
    </div>
    
    <div class="card-body">
        <?php Pjax::begin([
            'id' => 'grid-pjax',
            'timeout' => 10000,
            'enablePushState' => false,
        ]); ?>
        
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-striped table-hover'],
            'options' => ['class' => 'grid-view', 'style' => 'display: flex; flex-direction: column;'],
            'summary' => '<div class="summary-info mb-3">Showing <b>{begin}-{end}</b> of <b>{totalCount}</b> contacts</div>',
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
                    'attribute' => 'customer_id',
                    'value' => 'customer.name',
                    'headerOptions' => ['style' => 'width: 160px;'],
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
                    'attribute' => 'email',
                    'format' => 'email',
                    'value' => function($model) {
                        return $model->email ? $model->email : '-';
                    },
                ],
                [
                    'attribute' => 'job_position',
                    'value' => function($model) {
                        return $model->job_position ? $model->job_position : '-';
                    },
                ],
                [
                    'attribute' => 'phone',
                    'value' => function($model) {
                        return $model->phone ? $model->phone : '-';
                    },
                ],
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'width: 100px;'],
                    'value' => function ($model) {
                        $statusClasses = [
                            'active' => 'success',
                            'deleted' => 'danger',
                            'inactive' => 'warning',
                        ];
                        $statusClass = $statusClasses[strtolower($model->status)] ?? 'secondary';
                        return '<span class="badge bg-' . $statusClass . ' p-2">' . 
                               Html::encode($model->status) . '</span>';
                    }
                ],
                [
                    'attribute' => 'created_at',
                    'headerOptions' => ['style' => 'width: 150px;'],
                    'value' => function ($model) {
                        if (!empty($model->created_at)) {
                            $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
                            return $datetime ? $datetime->format('d/m/Y H:i') : '';
                        }
                        return '';
                    },
                ],
                [
                    'attribute' => 'created_by',
                    'headerOptions' => ['style' => 'width: 100px;'],
                ],
                [
                    'header' => '',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'width: 80px;'],
                    'contentOptions' => ['class' => 'text-end'],
                    'value' => function ($model) {
                        $customer = Yii::$app->request->get('customer');
                        return ButtonDropdown::widget([
                            'label' => '<i class="bi bi-three-dots-vertical"></i>',
                            'encodeLabel' => false,
                            'buttonOptions' => ['class' => 'btn btn-outline-secondary btn-sm'],
                            'dropdown' => [
                                'items' => [
                                    ['label' => '<i class="bi bi-eye me-2"></i> View', 'url' => Url::to(['view', 'id' => $model->id, 'customer' => $customer])],
                                    ['label' => '<i class="bi bi-pencil me-2"></i> Update', 'url' => Url::to(['update', 'id' => $model->id, 'customer' => $customer])],
                                    ['label' => '<i class="bi bi-trash me-2"></i> Delete', 'url' => Url::to(['delete', 'id' => $model->id, 'customer' => $customer]), 'linkOptions' => [
                                        'data' => [
                                            'confirm' => 'Are you sure you want to delete this item?',
                                            'method' => 'post',
                                        ],
                                    ]],
                                ],
                                'encodeLabels' => false,
                                'options' => ['class' => 'dropdown-menu dropdown-menu-end'],
                            ],
                            'options' => [
                                'class' => ['action-button', 'small-button'],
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