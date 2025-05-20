<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Customer $model */
/** @var app\models\Contact $modelContact */

$this->title = 'Create Customer';
$this->params['breadcrumbs'][] = ['label' => 'Customers', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="customer-create col-xl-6 col-8">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class=" text-center w-100">
            <?= Html::encode($this->title) ?>
        </h1>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <?= $this->render('_form', [
                'model' => $model,
                'modelContact' => $modelContact,
                'isUpdate' => false,
                'isCreated' => true
            ]) ?>
        </div>
    </div>
</div>