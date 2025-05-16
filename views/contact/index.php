<?php

use app\models\contact;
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


$this->title = 'Contacts';
$customer = yii::$app->request->get('customer');
if ($customer) {
    $this->params['breadcrumbs'][] = ['label' => 'Customers', 'url' => ['../customer/index']];
}
$this->params['breadcrumbs'][] = $this->title;
?>
<?php Pjax::begin([
    'id' => 'grid-pjax',
    'timeout' => 10000,
    'enablePushState' => false,
]); ?>
<div class="contact-index">
    <h1>
        <?= Html::encode($this->title) ?>
    </h1>
    <div class="d-flex justify-content-end align-items-center mb-1">
        <p>
            <?= Html::a('Create Contact', ['create', 'customer' => yii::$app->request->get('customer')], ['class' => 'btn btn-success']) ?>
        </p>
    </div>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,

        'columns' => [
            'id',

            [
                'attribute' => 'customer_id',
                'value' => 'customer.name'
            ],
            'name',
            'email:email',
            'job_position',
            'phone',
            'status',
            [
                'attribute' => 'created_at',
                'value' => function ($model) {
                    if (!empty($model->created_at)) {
                        $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
                        return $datetime ? $datetime->format('Y-m-d H:i:s') : '';
                    }
                    return '';
                },
            ],
            'created_by',
            [
                'header' => '',
                'format' => 'raw',
                'value' => function ($dataProvider) {
                    $customer = Yii::$app->request->get('customer');
                    return ButtonDropdown::widget([
                        'label' => 'Action',
                        'dropdown' => [
                            'items' => [
                                ['label' => 'View', 'url' => Url::to(['view', 'id' => $dataProvider->id, 'customer' => $customer])],
                                ['label' => 'Update', 'url' => Url::to(['update', 'id' => $dataProvider->id, 'customer' => $customer])],
                                ['label' => 'Delete', 'url' => Url::to(['delete', 'id' => $dataProvider->id, 'customer' => $customer])],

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