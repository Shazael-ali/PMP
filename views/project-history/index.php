<?php

use app\models\ProjectHistory;
use yii\bootstrap5\LinkPager;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\ProjectHistorySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Project History';
$customer = yii::$app->request->get('customer');

$this->params['breadcrumbs'][] = ['label'=>'Customers ('.$details->name.')' ,'url'=>['..\customer\view','id'=>$customer]];
$this->params['breadcrumbs'][] = $this->title;

?>
    <?php Pjax::begin([ 'id' => 'grid-pjax',
 'timeout' => 10000,
 'enablePushState' => true,]

    ); ?>
<div class="project-history-index">



    <div class="d-flex justify-content-center my-2 ">

        <h2>
            <?= $details->name ?>
            <span class="text-warning h4"><i>( <?= $details->quotation->curn_reference?> )</i></span>


        </h2>

    </div>




    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pager' => [
        'class' => LinkPager::class,
        ],
       'columns' => [
       'id',

       'phase',
       'status',
       [
       'attribute' => 'created_at',
       'value' => function ($model) {
        if(!empty($model->created_at)){
            $datetime = DateTime::createFromFormat('YmdHis', $model->created_at);
            return $datetime?$datetime->format('Y-m-d H:i:s'):'';
        }return '';
       },
       ],
       'created_by',

       [
       'header' => '',
       'format' => 'raw',
       'value' => function ($model) {

       return Html::a('View History', ['view', 'id' => $model->id,'project'=>$model->project_id,'customer'=>$model->project->customer->id], ['class' => 'btn btn-success']);
       },
       ],
       ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
