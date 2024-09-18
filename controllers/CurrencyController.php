<?php

namespace app\controllers;

use app\enums\ContentStatus;
use app\models\Currency;
use app\models\CurrencySearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * CurrencyController implements the CRUD actions for Currency model.
 */
class CurrencyController extends Controller
{



    public function actionIndex()
    {
        $searchModel = new CurrencySearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }


    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new Currency();
        $model->status=ContentStatus::ACTIVE;
        $model->created_by =Yii::$app->user->identity->firstname;

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                if($model->validate()){
                  if($model->save()){

                      Yii::$app->session->setFlash('success', 'Currency is created successfly');
                      return $this->redirect(['view', 'id' => $model->id]);
                  }else{
                        Yii::$app->session->setFlash('error', 'Currency cant not created ,please check field');
                  }

                }else{
                     Yii::$app->session->setFlash('error', 'Currency cant not created ,please check field');
                }
                return $this->redirect(['view', 'id' => $model->id]);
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

       $model->updated_by =Yii::$app->user->identity->firstname;
       if ($this->request->isPost && $model->load($this->request->post()) ) {
       if($model->save()){
       Yii::$app->session->setFlash('success', $model->name.' Currency is Updated successfly');
       return $this->redirect(['view', 'id' => $model->id]);
       }else{
       Yii::$app->session->setFlash('error', $model->name.'Currency is UnUpdated!! , Check your Data');
       return $this->render('update', [
       'model' => $model,
       ]);
       }

       }

       return $this->render('update', [
       'model' => $model,
       ]);
       }

    public function actionDelete($id)
    {
        $model=$this->findModel($id);
        $model->status=ContentStatus::DELETED;
        $model->save();
        Yii::$app->session->setFlash('success', $model->name.' '.'is successfly Deleted !!');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Currency::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
