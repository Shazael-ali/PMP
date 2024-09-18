<?php

use app\models\Quotation;
use yii\bootstrap5\ButtonDropdown;
use yii\bootstrap5\LinkPager;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Quotations';
if (yii::$app->request->get('customer')) {
    $this->params['breadcrumbs'][] = ['label' => 'Customers', 'url' => ['../customer/index']];
}
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="quotation-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Quotation', ['create', 'customer' => yii::$app->request->get('customer')], ['class' => 'btn btn-success']) ?>
    </p>



    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pager' => [
            'class' => LinkPager::class,
        ],
        'columns' => [

            'id',
            [
                'attribute' => 'customer_id',
                'value' => 'customer.name'
            ],
            [
                'attribute' => 'quotation_type_id',
                'value' => 'quotationType.name'
            ],

            'status',
            'curn_reference',
            [
                'attribute' => 'amount',
                'format' => ['decimal', 0],
                'label' => 'Amount',
            ],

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
    ]);

    ?>



</div>
