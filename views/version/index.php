<?php

use app\models\Version;
use yii\bootstrap5\ButtonDropdown;
use yii\bootstrap5\LinkPager;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Versions';
$this->params['breadcrumbs'][] = ['label' => 'Quotation', 'url' => ['../quotation/view','id'=> yii::$app->request->get('quotation')]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="version-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Version', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

 <?php
           $dataProvider = new ArrayDataProvider([
            'allModels' => $model,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort'=>[
                'attributes'=>[
                    'id',
                    'reference',
                    'duration',
                    'amount',
                    'currency.name',
                    'description',
                    'Quotation','status'

                ]
            ]
        ]);?>
      <?= GridView::widget([
        'dataProvider' => $dataProvider ,
         'pager' => [
         'class' => LinkPager::class,
         ],
        'columns' => [


            'id',
              'reference',
                [
                'attribute' => 'duration',
                'label' => 'Duration (Weeks)',

                ],
            [
                'attribute' => 'amount',
                'format' => ['decimal', 2],
                'label' => 'Amount',
            ],
            'currency.name',
            'description',


            [
                'attribute' => 'Quotation',
                'format' => 'raw',
                'value' => function ($model) {
                if ($model->pdf_file) {

                    $url = $model->pdf_file;


                    return "<a href='{$url}' target='_blank'><div class='pdf_image'></div></a>";
                }

                return '';
                },
            ],

            'status',

              [
              'header' => '',
              'format' => 'raw',
              'value' => function ($model) {
                if($model->status !== 'rejected'){
                return ButtonDropdown::widget([
                 'label' => 'Action',
                  'dropdown' => [
                  'items' => [
                    ['label' => 'Update', 'url' => Url::to(['update','id' => $model->id, 'quotation' => $model->quotation_id,'customer'=>yii::$app->request->get('customer')]), ],

              ],
              'options' => ['class' => 'dropdown-menu'],
              ],
              'options' => [
              'class'=> 'action-button',
              'onclick' => 'redirectDropdown(event)',
              ],
              ]);
              }else{
                return '';
              }
              },
              ],


        ],
    ]); ?>


</div>
