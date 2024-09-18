<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\contact $model */
$customer = yii::$app->request->get('customer');
$this->title = 'Update Contact: ' . $model->name;
if($customer){
$this->params['breadcrumbs'][] =['label'=>'Customer ('.$model->customer->name.')' ,'url'=>['../customer/view','id'=>$customer]];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id ,'customer'=>$model->customer->id]];
}else{
$this->params['breadcrumbs'][] = ['label' => 'Contacts', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
}

$this->params['breadcrumbs'][] = 'Update';
?>
<div class="contact-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
         'isUpdate'=>true
    ]) ?>

</div>
