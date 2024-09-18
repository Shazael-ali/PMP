<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Quotation $model */

$this->title = 'Update Quotation: ' . $model->customer->name;
$customer=yii::$app->request->get('customer');
if($customer){
    $this->params['breadcrumbs'][] = ['label' => 'Quotations', 'url' => ['index','customer'=>$customer]];
    $this->params['breadcrumbs'][] = ['label' => $model->customer->name, 'url' => ['view', 'id' => $model->id ,'customer'=>$customer]];
}else{
$this->params['breadcrumbs'][] = ['label' => 'Quotations', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->customer->name, 'url' => ['view', 'id' => $model->id]];
}

$this->params['breadcrumbs'][] = 'Update';
?>
<div class="quotation-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model

    ]) ?>

</div>
