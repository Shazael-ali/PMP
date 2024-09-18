<?php

namespace app\controllers;

use app\enums\ServiceStatus;
use app\models\Project;
use app\models\ProjectService;
use app\models\ProjectServiceSearch;
use DateTime;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;



class ProjectServiceController extends Controller
{

    public function actionIndex($project)
    {
        $searchModel = new ProjectServiceSearch();
        $dataProvider = $searchModel->search($this->request->queryParams,$project);
        $details = Project::findOne(['id'=>$project]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'details' =>$details
        ]);
    }


    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }


    public function actionCreate($project)
    {
        $project = Project::findone(['id' => $project]);
        $model = new ProjectService();
        $model->project_id = $project->id;
        $model->status= ServiceStatus::WAITING;
        $model->created_by = yii::$app->user->identity->firstname;
        if ($this->request->isPost) {
            if ($model->load($this->request->post()) ) {
                if($model->validate()){
                     $this->nextDue($model,$model->duration);
                   //  $model->next_due_date = date('Y-m-d H:i:s',strtotime('+1 year',strtotime($model->start_date)));
                    if($model->checkAvailbleService($model) == 0){
                         if($model->save(false)){
                         Yii::$app->session->setFlash('sucess','Service successfuly created');
                         return $this->redirect(['/project/view','id'=>$model->project->id]);
                         }
                    }else{
                          Yii::$app->session->setFlash('danger',$model->service->name.' is already exist!!');
                    }

                }else{
                      Yii::$app->session->setFlash('danger','Service unsuccessfuly created!!');
                       return $this->render('create', [
                       'model' => $model,
                       ]);
                }

            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }


    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->updated_by = yii::$app->user->identity->firstname;
        if ($this->request->isPost && $model->load($this->request->post())) {
              $this->nextDue($model,$model->duration);
             if ($model->save()) {
             Yii::$app->session->setFlash('success', ' service is Updated successfly');
              return $this->redirect(['/project/view','id'=>$model->project->id]);

             } else {
             Yii::$app->session->setFlash('danger', ' service is UnUpdated!! , Check your Data');
             return $this->render('update', [
             'model' => $model,
             'project' => $model->project->id
             ]);
             }

        }

        return $this->render('update', [
            'model' => $model,
            'project' => $model->project->id
        ]);
    }


    public function actionCancel($id)
    {
         $model=$this->findModel($id);
         $model->status=ServiceStatus::CANCEL;
         $model->save();
         Yii::$app->session->setFlash('danger', $model->project->name.' with '.$model->service->name.' is successfly Canceld !!');
          return $this->redirect(['/project/view','id'=>$model->project->id]);
    }

    protected function findModel($id)
    {
        if (($model = ProjectService::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    private function nextDue($model,$duration){

        if($duration ==='monthly'){
               $model->next_due_date = date('Y-m-d H:i:s',strtotime('+1 month',strtotime($model->start_date)));
        }
        elseif($duration ==='yearly'){
               $model->next_due_date = date('Y-m-d H:i:s',strtotime('+1 year',strtotime($model->start_date)));
        }
    }
}
