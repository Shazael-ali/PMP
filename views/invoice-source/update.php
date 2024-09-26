<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\InvoiceSource $model */

$this->title = 'Update Invoice Source: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Invoice Sources', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="invoice-source-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'isUpdate'=> true
    ]) ?>

</div>
