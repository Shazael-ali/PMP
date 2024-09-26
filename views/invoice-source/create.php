<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\InvoiceSource $model */

$this->title = 'Create Invoice Source';
$this->params['breadcrumbs'][] = ['label' => 'Invoice Sources', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="invoice-source-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'isUpdate'=> false
    ]) ?>

</div>
