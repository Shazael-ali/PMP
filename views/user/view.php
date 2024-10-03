<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = $model->firstname . ' ' . $model->lastname;
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="user-view">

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
            'firstname',
            'lastname',
            'email:email',
            'phone',
            'status',
            'type',
            [
            'attribute' => 'created_at',
            'value' => function ($model) {
            if(!empty($model->created_at)){
            $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
            return $datetime?$datetime->format('Y-m-d H:i:s'):'';
            }return '';
            },
            ],
            [
            'attribute' => 'updated_at',
            'value' => function ($model) {
            if(!empty($model->update_at)){
            $datetime = DateTime::createFromFormat('YmdHis', $model->update_at);
            return $datetime?$datetime->format('Y-m-d H:i:s'):'';
            }
            },
            ],
            'created_by',
            'updated_by'

        ],
    ]) ?>

</div>
