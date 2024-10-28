<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\InvoiceSource $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Invoice Sources', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="invoice-source-view">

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
            'country_id',
            'name',
            'tax',
            'omit_tax',
            'address',
            'status',
            [
                'attribute'=> 'file_image',
                'format' =>'html',
                'value' => function($model){
                 return Html::img($model->file_image, ['width' => '300px','height'=> '70px']);

                 }
            ],
             [
             'attribute' => 'created_at',
             'value' => function ($model){
             if(!empty($model->created_at)){
             $datetime = DateTime::createFromFormat('YmdHis',$model->created_at);
             return $datetime ? $datetime->format('Y-m-d H:i:s') : '';
             }return '';
             }
             ],
            [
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
