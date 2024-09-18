<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\QuotationType $model */

$this->title = Yii::t('app', 'Create Quotation Type');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Quotation Types'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="quotation-type-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'isUpdate'=>false
    ]) ?>

</div>
