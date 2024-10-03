<?php


use yii\bootstrap5\ButtonDropdown;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\web\View;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\CurrencySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Currency');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="currency-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Create Currency'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [


            'id',
            'name',
            'status',
           [
           'attribute' => 'created_at',
           'value' => function ($model) {
           if(!empty($model->created_at)){
                $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
                return $datetime?$datetime->format('Y-m-d H:i:s') : '';
           } return '';
           },
           ],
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
            'class'=> ['action-button','small-button'],
            'onclick' => 'redirectDropdown(event)',
            ],
            ]);

            },
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>
    <?php
$this->registerJs('
    jQuery("#w0").on("keyup", "input", function() {
        jQuery(this).change();
        // OR $.pjax.reload({container: \'#w0\'});
    });
', View::POS_READY);
?>

</div>
