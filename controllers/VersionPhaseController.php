<?php

namespace app\controllers;

use app\enums\ContentStatus;
use app\enums\QuotationStatus;
use app\models\Customer;
use app\models\Quotation;
use app\models\Version;
use app\models\VersionPhase;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;


class VersionPhaseController extends Controller
{



    public function actionIndex($version)
    {
        $model = VersionPhase::find()->where(['version_id' => $version])->all();
        return $this->render('index', [
             'model' => $model,
             'version' => $version

        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }


    public function actionCreate($version)
    {
        $model = new VersionPhase();
        $model->version_id=$version;
        $model->status =  ContentStatus::ACTIVE;
        $model->created_by =Yii::$app->user->identity->firstname;

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) ) {
                if($model->validate()){
                    if($this->checkAvailble($model)<=0){
                        if($model->save()){
                           Yii::$app->session->setFlash('success', 'Phase is created !!');
                         return $this->redirect(['version/view', 'id' => $model->version->id,'quotation'=>$model->version->quotation_id]);
                         }
                    }else{
                         Yii::$app->session->setFlash('error','<b>'.$model->phase->name.'</b> phase is already exist for This Quotation !!');
                         $model->phase_id='';
                         $model->duration ='';
                    }

                }else{
                      Yii::$app->session->setFlash('error', 'Failed to Create !!');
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
        $model->updated_by = Yii::$app->user->identity->firstname;
        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['version/view', 'id' => $model->version->id, 'quotation'=>$model->version->quotation_id]);
        }

        return $this->render('update', [
            'model' => $model,

        ]);
    }

    public function actionDelete($id)
    {
         if($this->findModel($id)){
         $model = VersionPhase::find()->where(['id' => $id])->one();
         $model->status = ContentStatus::DELETED;
         $model->save();
         Yii::$app->session->setFlash('success', 'your Phase is Deleted!!');
         return $this->redirect(['version/view', 'id' => $model->version->id, 'quotation'=>$model->version->quotation_id]);
         }
    }


    protected function findModel($id)
    {
        if (($model = VersionPhase::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }


     private function checkAvailble($model){
      return Version::find()
      ->innerJoin('version_phase','version_phase.version_id = version.id')
      ->where(['version.status'=>QuotationStatus::ACCEPTED,'version_phase.status'=>ContentStatus::ACTIVE,'version_phase.phase_id' => $model->phase_id , 'version.quotation_id'=> $model->version->quotation->id])
      ->count();
     }
}
