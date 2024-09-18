<?php

use app\models\User;
use yii\bootstrap5\ButtonDropdown;
use yii\bootstrap5\LinkPager;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var array $users */

$this->title = 'Users';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create User', ['/user/create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>
    <?= GridView::widget([

        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => function ($model) {
            if ($model->status == 'deleted') {
                return ['class' => 'danger'];
            } else {
                return ['class' => 'success'];
            }
        },
          'pager'=>[
          'class'=>LinkPager::class,
          ],
        'columns' => [

            'id',
            'firstname',
            'lastname',
            'email:email',
            'status',
             'created_by',
             'updated_by',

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

</div>
