<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Phase $model */

$this->title = Yii::t('app', 'Create Phase');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Phases'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="phase-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'isUpdate' => false
    ]) ?>

</div>
