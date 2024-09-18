<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Quotation $model */

$this->title = 'Create Quotation';
$customer=yii::$app->request->get('customer');
if($customer){
$this->params['breadcrumbs'][] = ['label' => 'Customer ( '.$this->title.' )', 'url' => ['../customer/view','id'=>$customer]];
$this->params['breadcrumbs'][] = ['label' => 'Quotations', 'url' => ['index','customer'=>$customer]];
}else{
    $this->params['breadcrumbs'][] = ['label' => 'Quotations', 'url' => ['index']];
}

$this->params['breadcrumbs'][] = $this->title;
print_r($model->getErrorSummary(true));
?>

<div class="quotation-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model
      ,
    ]) ?>

</div>
