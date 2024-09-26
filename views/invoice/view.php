<?php

use app\models\InvoiceDetailsSearch;
use yii\bootstrap5\LinkPager;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\Invoice $model */

$this->title = $model->invoice_number;
$this->params['breadcrumbs'][] = ['label' => 'Invoices', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
 Pjax::begin([
 'id' => 'grid-pjax',
 'timeout' => 10000,
 'enablePushState' => false, // Disable browser URL change
 ]);
?>
<div class="invoice-view">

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

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'customer.name',
            'project.name',
            'invoice_number',
            'po',
            'note:ntext',
            'terms',
            'discount',
             [
             'attribute' => 'sub_total',
             'value'=> !empty($model->sub_total) ? number_format($model->sub_total) : 0.0
             ],
              [
              'attribute' => 'tax',
              'value'=> !empty($model->tax) ? number_format($model->tax) : 0.0
              ],
            [
                'attribute' => 'total_amount',
                'value'=> !empty($model->total_amount) ? number_format($model->total_amount) : 0.0
            ],
            'invoice_date',
            'due_date',
            'note',
            'status',
            'created_at',
            'updated_at:datetime',
            'created_by',
            'updated_by',
        ],
    ]) ?>

</div>


    <div class="project-view my-5">
        <?php
        $searchModel = new InvoiceDetailsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $model->id);




        ?>
        <div class="col-md-12">
            <h2> <i class="bi bi-receipt text-info"></i> Items : <?= $this->title ?> (<?= $model->project->name ?>)</h2>

            <div>
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'pager' => [
                        'class' => LinkPager::class,
                    ],
                    'columns' => [

                         'item',
                         'rate',
                         'amount',
                         'tax',
                         'discount',
                         'discount_rate',
                         'currency',

                        [
                            'header' => '',
                            'format' => 'raw',
                            'value' => function ($model) {

                                return Html::a('More', ['invoice-details/view', 'id' => $model->id, 'invoice_id' => $model->invoice_id], ['class' => 'btn btn-success']);
                            },
                        ],


                    ],
                ]);

                 Pjax::end();
                 ?>
            </div>

        </div>


    </div>
