<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Project $model */

$this->title = Yii::t('app', 'Create Project');
$customer=yii::$app->request->get('customer');
if($customer){
$this->params['breadcrumbs'][] = ['label'=>'Customer ( '.$model->customer->name .')', 'url' =>['..\customer\view','id' =>$customer]];

}else{
$this->params['breadcrumbs'][] = ['label' => 'Projects', 'url' => ['index']];
}
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="project-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'isUpdate'=>false,
        'quotation' => $quotation ?? null,
        'customerSelected' => $customerSelected ?? null,
    ]) ?>

</div>
