<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\VersionPhase $model */

$this->title = $model->phase->name;
$this->params['breadcrumbs'][] = ['label' => 'Version (' . $model->version->reference . ')', 'url' => ['../version/view', 'id' => $model->version->id, 'quotation' => $model->version->quotation_id]];

$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="version-phase-view">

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
            'version.reference',
            'phase.name',
            [
                'attribute' => 'duration',
                'label' => 'Duration (Weeks)',

            ],

            'status',
            [
                'attribute' => 'created_at',
                'value' => function ($model) {
                    if (!empty($model->created_at)) {
                        $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
                        return $datetime?$datetime->format('Y-m-d H:i:s') : '';
                    }
                    return '';
                },
            ],
            [
                'attribute' => 'updated_at',
                'value' => function ($model) {
                    if (!empty($model->update_at)) {
                        $datetime = DateTime::createFromFormat('YmdHis', $model->update_at);
                        return $datetime?$datetime->format('Y-m-d H:i:s') : '';
                    }
                },
            ],
            'created_by',
            'updated_by',
        ],
    ]) ?>

</div>
