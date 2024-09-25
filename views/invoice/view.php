<?php

use app\models\InvoiceDetailsSearch;
use yii\bootstrap5\LinkPager;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Invoice $model */

$this->title = $model->invoice_number;
$this->params['breadcrumbs'][] = ['label' => 'Invoices', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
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


                        'id',

                        // [
                        //    'attribute'=>'project_id' ,
                        //    'value' => 'project.quotation.curn_reference'
                        // ],

                        'phase',
                        'status',
                        // [
                        //     'attribute' => 'created_at',
                        //     'value' => function ($model) {
                        //         $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
                        //         return $datetime->format('Y-m-d H:i:s');
                        //     },
                        // ],
                        'created_by',
                        // [
                        //     'header' => '',
                        //     'format' => 'raw',
                        //     'value' => function ($model) {

                        //         return Html::a('View History', ['project-history/view', 'id' => $model->id, 'project' => $model->project_id, 'customer' => $model->project->customer->id], ['class' => 'btn btn-success']);
                        //     },
                        // ],


                    ],
                ]);

                ?>
            </div>

        </div>


    </div>
