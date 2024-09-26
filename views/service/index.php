<?php

use app\models\Service;
use yii\bootstrap5\ButtonDropdown;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\ServiceSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Services';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="service-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Service', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]);
    ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [


            'id',
            'name',
            'description:ntext',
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
                            'class' => ['action-button', 'small-button'],
                            'onclick' => 'redirectDropdown(event)',
                        ],
                    ]);
                },
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
