<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\InvoiceDetails $model */

$this->title = $model->item .' ( '.$model->invoice->invoice_number.' ) ';

$this->params['breadcrumbs'][] = ['label' => 'Invoice','url'=>['../invoice/view','id'=>$model->invoice_id]];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="invoice-details-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['../invoice/update', 'id' => $model->invoice_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id,'invoice_id' => $model->invoice_id], [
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

            'invoice.invoice_number',
            'item',
            'qty',
            [
                'attribute' =>'rate',
                'value' => !empty($model->rate) ? number_format($model->rate): 0.0
            ],

             [
               'attribute' => 'amount',
               'value' => !empty($model->amount) ? number_format($model->amount) : 0.0
             ],
            'tax',
            'currency',
            'description',

            [
                'attribute'=>'created_at',
                'value' => function($model){
                    if(!empty($model->created_at)){
                     $datetime = DateTime::createFromFormat('YmdHis',$model->created_at);
                     return $datetime ? $datetime->format('Y-m-d H:i:s') : '';
                    }return '';

                }
            ],
            [
                 'attribute'=>'updated_at',
                 'value' => function($model){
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
