<?php

use app\models\Customer;
use yii\bootstrap5\ButtonDropdown;
use yii\bootstrap5\LinkPager;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Customers';
$this->params['breadcrumbs'][] = $this->title;
?>
  <?php Pjax::begin(); ?>
<div class="customer-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Customer', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
          'pager' => [
          'class' => LinkPager::class,
          ],
        'columns' => [

            'id',
            'name',

            [
                'attribute'=>'business_id',
                'value'=>'business.name'
            ],
            'code',
            [
              'attribute' =>'lead',
               'format' => 'raw',
               'value' => function ($dataProvider) {
               return Html::checkbox('lead', $dataProvider->lead == 1, [
               'disabled' => true,
               ]);
               }
            ]
            ,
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
                                ['label' => 'Contact','url'=> Url::to(['contact/index', 'customer'=> $dataProvider->id])],
                                ['label' => 'Quotations', 'url' => Url::to(['quotation/index', 'customer' => $dataProvider->id])],
                                ['label' => 'Projects', 'url'=>Url::to(['project/index','customer'=>$dataProvider->id]),'visible' => $dataProvider->lead === 0]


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
