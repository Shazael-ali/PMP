<?php

use app\models\Project;
use yii\bootstrap5\ButtonDropdown;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\ProjectSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Projects');
$customer = yii::$app->request->get('customer');
if ($customer) {
    $this->params['breadcrumbs'][] = ['label' => 'Customers', 'url' => ['../customer/index']];
}
$this->params['breadcrumbs'][] = $this->title;
?>
<?php Pjax::begin([
    'id' => 'grid-pjax',
    'timeout' => 10000,
    'enablePushState' => true, // Disable browser URL change
]);  ?>
<div class="project-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Project', ['create', 'customer' => yii::$app->request->get('customer')], ['class' => 'btn btn-success']) ?>
    </p>


    <?php // echo $this->render('_search', ['model' => $searchModel]);
    ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,

        'columns' => [


            'id',
            [
                'attribute' => 'customer_id',
                'value' => 'customer.name'
            ],
            [
                'attribute' => 'quotation_id',
                'value' => 'quotation.curn_reference'
            ],

            'name',
            'description',
            'status',

            [
                'header' => '',
                'format' => 'raw',
                'value' => function ($dataProvider) {
                    $customer = yii::$app->request->get('customer');
                    return ButtonDropdown::widget([
                        'label' => 'Action',
                        'dropdown' => [
                            'items' => [
                                ['label' => 'View', 'url' => Url::to(['view', 'id' => $dataProvider->id, 'customer' => $customer])],
                                ['label' => 'Update', 'url' => Url::to(['update', 'id' => $dataProvider->id, 'customer' => $customer])],
                                ['label' => 'Delete', 'url' => Url::to(['delete', 'id' => $dataProvider->id, 'customer' => $customer])],
                                ['label' => 'Services','url'=> Url::to(['project-service/index','project'=>$dataProvider->id])]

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
