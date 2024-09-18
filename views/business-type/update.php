<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BusinessType $model */

$this->title = Yii::t('app', 'Update Business Type: {name}', [
    'name' => $model->name,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Business Types'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="business-type-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
         'isUpdate'=>true
    ]) ?>

</div>
