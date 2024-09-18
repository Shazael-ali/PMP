<?php


use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\widgets\ActiveForm;



$this->title = 'Create user';
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="user-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'isUpdate' => false
    ]) ?>

</div>
