<?php

namespace app\controllers;

use app\models\Project;
use app\models\ProjectHistory;
use app\models\ProjectHistorySearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ProjectHistoryController implements the CRUD actions for ProjectHistory model.
 */
class ProjectHistoryController extends Controller
{


    public function actionIndex()
    {
        $searchModel = new ProjectHistorySearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
         $customer = Yii::$app->request->get('customer');
          $project = Yii::$app->request->get('project');
         $details = Project::find()->where(['id'=>$project ,'customer_id'=> $customer])->one();

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'details' => $details
        ]);
    }

    //  public function actionIndex($project)
    //  {
    //  $customer = Yii::$app->request->get('customer');
    //  $details = Project::find()->where(['id'=>$project ,'customer_id'=> $customer])->one();
    //  $model = ProjectHistory::find()->where(['project_id'=>$project])->all();
    //  return $this->render('index', [
    //  'model' => $model,'details' => $details
    //  ]);
    //  }

    public function actionView($id, $project)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
            'project' => $project
        ]);
    }
    protected function findModel($id)
    {
        if (($model = ProjectHistory::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
