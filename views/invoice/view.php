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
    <!-- invoice Details data -->
     <?php
        $searchModel = new InvoiceDetailsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $model->id);

        ?>
    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>

          <?= Html::a('Generate PDF', ['generate-pdf', 'id' => $model->id], ['class' => 'btn btn-info', 'target' => '_blank', 'data-pjax' => '0']) ?>
          <div>
            <?php
        // var_dump($model->getInvoiceDetails()) ?>
        </div>


    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'invoice_number',
            'invoice_date',
            'due_date',
            'customer.name',
            'project.name',
            'po',
            'terms',
             [
             'attribute' => 'sub_total',
             'value'=> !empty($model->sub_total) ? number_format($model->sub_total) : 0.0
             ],
             'discount',
              [
              'attribute' => 'tax',
              'value'=> !empty($model->tax) ? number_format($model->tax) : 0.0
              ],
            [
                'attribute' => 'total_amount',
                'value'=> !empty($model->total_amount) ? number_format($model->total_amount) : 0.0
            ],
            'note',
            'status',

              [ 'attribute' => 'created_at',
                  'value' => function ($model) {
                  if (!empty($model->created_at)) {
                  $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
                  return $datetime ? $datetime->format('Y-m-d H:i:s') : '';
                  }
                  return '';

                  }

              ],[
                'attribute' => 'updated_at',
                'value' => function ($model){
                    if(!empty($model->updated_at)){
                        $datetime = DateTime::createFromFormat('YmdHis',$model->updated_at);
                        return $datetime ? $datetime->format('Y-m-d H:i:s') : '';
                    }return '';
                }
              ],
            'created_by',
            'updated_by',
        ],
    ]) ?>

</div>


    <div class="project-view my-5">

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
                         'qty',
                         [
                            'attribute' =>'rate',
                            'format' => ['decimal',0],
                            'value' =>  'rate'

                         ],
                          'tax',

                         [
                            'attribute'=> 'amount',
                            'format' => ['decimal',0],
                            'value' => 'amount'

                         ],
                         'discount',
                         'discount_rate',
                         'currency',
                         'created_by',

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
