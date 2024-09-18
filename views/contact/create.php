<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\contact $model */
$customer = yii::$app->request->get('customer');
$this->title = 'Create Contact';
if($customer){
$this->params['breadcrumbs'][] =['label'=>'Customer ('.$model->customer->name.')','url'=>['../customer/view','id'=>$customer]];
}else{
$this->params['breadcrumbs'][] = ['label' => 'Contacts', 'url' => ['index']];
}


$this->params['breadcrumbs'][] = $this->title;
?>
<div class="contact-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'isUpdate'=>false
    ]) ?>

</div>
