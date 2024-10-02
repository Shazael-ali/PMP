<?php

use app\models\Country;
use yii\bootstrap5\ButtonDropdown;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\CountrySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Countries';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="country-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Country', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [



            'name',
            'code',
            'phone_code',
            'status',
            'created_by',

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
