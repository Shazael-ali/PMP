<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Country $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Countries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="country-view">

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

            'name',
            'code',
            'phone_code',
            'status',

            ['attribute' => 'created_at',
              'value'=> function($model){
                  if(!empty($model->created_at)){
                    $dateTime = DateTime::createFromFormat('YmdHis',$model->created_at);
                    return $dateTime? $dateTime->format('Y-m-d H:i:s') : '';


                  }return '';
              }
            ],
              ['attribute' => 'created_at',
              'value'=> function($model){
              if(!empty($model->updated_at)){
              $dateTime = DateTime::createFromFormat('YmdHis',$model->updated_at);
              return $dateTime? $dateTime->format('Y-m-d H:i:s') : '';


              }return '';
              }
              ],

            'created_by',
            'updated_by',
        ],
    ]) ?>

</div>
