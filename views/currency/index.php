<?php

use yii\bootstrap5\ButtonDropdown;
use yii\bootstrap5\LinkPager;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\web\View;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\CurrencySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Currency');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="currency-index card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="m-0"><i class="bi bi-currency-exchange me-2"></i><?= Html::encode($this->title) ?></h4>
        <?= Html::a('<i class="bi bi-plus-circle me-1"></i> Create Currency', ['create'], ['class' => 'btn btn-success']) ?>
    </div>

    <div class="card-body">
        <?php Pjax::begin(['id' => 'currency-grid']); ?>

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-striped table-hover'],
            'summary' => '<div class="summary-info mb-3">Showing <b>{begin}-{end}</b> of <b>{totalCount}</b> currencies</div>',
            'options' => ['class' => 'grid-view', 'style' => 'display: flex; flex-direction: column;'],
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
                    'headerOptions' => ['style' => 'width: 110px;'],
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
                                    [
                                        'label' => '<i class="bi bi-trash me-2"></i> Delete',
                                        'url' => ['delete', 'id' => $model->id],
                                        'linkOptions' => [
                                            'data' => [
                                                'confirm' => 'Are you sure you want to delete this item?',
                                                'method' => 'post',
                                            ],
                                        ]
                                    ],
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

jQuery('#w0').on('keyup', 'input', function() {
    jQuery(this).change();
});
", \yii\web\View::POS_HEAD);
?>