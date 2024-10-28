<?php

use app\models\InvoiceSource;
use yii\bootstrap5\ButtonDropdown;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\InvoiceSourceSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Invoice Sources';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="invoice-source-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Invoice Source', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [

           'name',
               [
               'attribute' => 'country_id',
               'value' => 'country.name'
               ],
            'tax',
            'omit_tax',
             [
             'attribute'=> 'file_image',
             'label' => 'Logo ',
             'format' =>'html',
             'value' => function($model){
             return Html::img($model->file_image, ['width' => '250px','height'=> '70px']);

             }
             ],
            'status',

         [
         'header' => '',
         'format' => 'raw',
         'value' => function ($dataProvider) {
         return ButtonDropdown::widget([
         'label' => 'Action',
         'dropdown' => [
         'items' => [
         ['label' => 'View', 'url' => Url::to(['view', 'id' => $dataProvider->id])],
         ['label' => 'Update', 'url' => Url::to(['update', 'id' => $dataProvider->id])],
         ['label' => 'Delete', 'url' => Url::to(['delete', 'id' => $dataProvider->id])],



         ],
         'options' => ['class' => 'dropdown-menu'],
         ],
         'options' => [
         'class'=> 'action-button',
         'onclick' => 'redirectDropdown(event)',
         ],
         ]);

         },
         ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
