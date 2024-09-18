<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Version $model */

$this->title = 'Create Version : '.$model->quotation->customer->name;
$quotation=yii::$app->request->get('quotation');
$customer=yii::$app->request->get('customer');
$this->params['breadcrumbs'][] = ['label' => $model->quotation->customer->name, 'url' => ['../customer/index']];
$this->params['breadcrumbs'][] = ['label' => 'Quotation', 'url' => ['../quotation/view','id'=> $quotation,'customer'=>$customer]];

$this->params['breadcrumbs'][] = $this->title;
?>
<div class="version-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'isUpdate' => false,
        'isCreate'=> true

    ]) ?>

</div>
