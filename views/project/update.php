<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Project $model */

$this->title = 'Update Project: ' . $model->name;
$customer=yii::$app->request->get('customer');
if($customer){
    $this->params['breadcrumbs'][] =['label'=>'Customer ( '.$model->customer->name.' )','url'=>['../customer/view','id'=>$customer]];
    $this->params['breadcrumbs'][] = ['label' => $model->customer->name, 'url' => ['view', 'id' => $model->id ,'customer'=>$customer]];
}else{
$this->params['breadcrumbs'][] = ['label' => 'Projects', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
}
print_r($model->getErrorSummary(true));

$this->params['breadcrumbs'][] = 'Update';
?>
<div class="project-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'isUpdate' => true
    ]) ?>

</div>
