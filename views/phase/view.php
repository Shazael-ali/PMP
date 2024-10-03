<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Phase $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Phases'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="phase-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'name',
            'status',

            [
                'attribute' => 'created_at',
                'value' => function ($model) {
                    if (!empty($model->created_at)) {
                        $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
                        return $datetime ? $datetime->format('Y-m-d H:i:s') : '';
                    }
                    return '';
                }
            ],

            [
                'attribute' => 'updated_at',
                'value' => function ($model) {
                    if (!empty($model->updated_at)) {
                        $datetime = DateTime::createFromFormat('YmdHis', $model->updated_at);
                        return $datetime ? $datetime->format('Y-m-d H:i:s') : '';
                    }
                    return '';
                }
            ],
            'created_by',
            'updated_by',
        ],
    ]) ?>

</div>
