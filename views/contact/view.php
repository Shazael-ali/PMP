<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\contact $model */
$customer = yii::$app->request->get('customer');
$this->title = $model->name;

if($customer){
$this->params['breadcrumbs'][] =['label'=>'Customer ('.$model->customer->name.')' ,'url'=>['../customer/view','id'=>$customer]];
}else{
$this->params['breadcrumbs'][] = ['label' => 'Contacts', 'url' => ['index']];
}

$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="contact-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id ,'customer'=>$customer], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id, 'customer'=>$customer], [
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
            'name',
            'email:email',
            'job_position',
            'phone',
            'status',
              [
              'attribute' => 'created_at',
              'value' => function ($model) {
              if(!empty($model->created_at)){
                $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
                return  $datetime? $datetime->format('Y-m-d H:i:s') : '';
              }
                return '';
              },
              ],
               [
               'attribute' => 'updated_at',
               'value' => function ($model) {
                if(!empty($model->updated_at)){
               $datetime = DateTime::createFromFormat('YmdHis', $model->updated_at);
               return  $datetime? $datetime->format('Y-m-d H:i:s') : '';
                }
                return '';
               },
               ],
            'created_by',
            'updated_by',
        ],
    ]) ?>

</div>
