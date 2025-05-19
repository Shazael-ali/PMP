<?php

use app\models\Quotation;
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

$this->title = 'Quotations';
if (yii::$app->request->get('customer')) {
    $this->params['breadcrumbs'][] = ['label' => 'Customers', 'url' => ['../customer/index']];
}
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="quotation-index card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="m-0"><i class="bi bi-file-earmark-text me-2"></i><?= Html::encode($this->title) ?></h4>
        <?= Html::a('<i class="bi bi-plus-circle me-1"></i> Create Quotation', ['create', 'customer' => yii::$app->request->get('customer')], ['class' => 'btn btn-success']) ?>
    </div>
    <div class="card-body">
        <?php Pjax::begin(['id' => 'quotation-grid']); ?>

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-striped table-hover'],
            'summary' => '<div class="summary-info mb-3">Showing <b>{begin}-{end}</b> of <b>{totalCount}</b> quotations</div>',
            'options' => ['class' => 'grid-view', 'style' => 'display: flex; flex-direction: column;'],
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
                    'headerOptions' => ['style' => 'width: 180px;'],
                ],
                [
                    'attribute' => 'quotation_type_id',
                    'value' => 'quotationType.name',
                    'headerOptions' => ['style' => 'width: 150px;'],
                ],
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'width: 120px;'],
                    'value' => function ($model) {
                        $statusClasses = [
                            'draft' => 'secondary',
                            'sent' => 'primary',
                            'approved' => 'success',
                            'rejected' => 'danger',
                            'expired' => 'warning',
                        ];
                        $statusClass = $statusClasses[strtolower($model->status)] ?? 'info';
                        return '<span class="badge bg-' . $statusClass . ' p-2">' .
                            Html::encode($model->status) . '</span>';
                    }
                ],
                [
                    'attribute' => 'curn_reference',
                    'headerOptions' => ['style' => 'width: 130px;'],
                ],
                [
                    'attribute' => 'amount',
                    'format' => ['decimal', 0],
                    'label' => 'Amount',
                    'headerOptions' => ['style' => 'width: 120px;'],
                    'contentOptions' => ['class' => 'text-end']
                ],
                [
                    'header' => '',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'width: 80px;'],
                    'contentOptions' => ['class' => 'text-end'],
                    'value' => function ($model) {
                        $dropdownButton = '
                        <button class="btn btn-outline-secondary btn-sm small-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>';
                        
                        return '<div class="dropdown">' . $dropdownButton . 
                            \yii\bootstrap5\Nav::widget([
                                'options' => ['class' => 'dropdown-menu dropdown-menu-end'],
                                'encodeLabels' => false,
                                'items' => [
                                    ['label' => '<i class="bi bi-eye me-2"></i> View', 'url' => ['view', 'id' => $model->id]],
                                    ['label' => '<i class="bi bi-pencil me-2"></i> Update', 'url' => ['update', 'id' => $model->id]],
                                ],
                            ]) . '</div>';
                    }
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