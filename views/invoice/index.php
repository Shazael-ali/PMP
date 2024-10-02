<?php

use app\models\Invoice;
use yii\bootstrap5\ButtonDropdown;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\InvoiceSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Invoices';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="invoice-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Invoice', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

             'invoice_number',
             'invoice_date',
             'due_date',
            [
                'attribute' => 'customer_id',
                'value' => 'customer.name'
            ],
            [
                'attribute' => 'project_id',
                'value' => 'project.name'
            ],

             [
             'attribute' => 'total_amount',
             'format' => ['decimal',1],
             'label' => 'Total Amount',
             ],
            'po',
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


</div>
