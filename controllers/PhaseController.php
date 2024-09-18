<?php

namespace app\controllers;

use app\enums\ContentStatus;
use app\models\Phase;
use app\models\PhaseSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * PhaseController implements the CRUD actions for Phase model.
 */
class PhaseController extends Controller
{

    public function actionIndex()
    {
        $searchModel = new PhaseSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }



    public function actionCreate()
    {
        $model = new Phase();
        $model->status = ContentStatus::ACTIVE;
        $model->created_by = Yii::$app->user->identity->firstname;

        if ($model->load(Yii::$app->request->post())) {
            if ($model->validate()) {
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', $model->name . ' is Created !!');
                    return $this->redirect('index');
                } else {
                    Yii::$app->session->setFlash('faild', $model->name . ' is not created !!');
                }
            } else {

                Yii::$app->session->setFlash('faild', 'Check the error');
            }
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
            if($model->validate()){
                if($model->save()){
                 yii::$app->session->setFlash('success',$model->name.'  Updated successfully');
                  return $this->redirect(['view', 'id' => $model->id]);
                }
            }else{
                   yii::$app->session->setFlash('faild',$model->name.'is Not Updated successfully!!, check your Fields');
            }

        }
        return $this->render('update', [
            'model' => $model,
        ]);
    }
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionDelete($id)
    {
        if ($this->findModel($id)) {
            $model = Phase::find()->where(['id' => $id])->one();

            $model->status = ContentStatus::DELETED;
            $model->save();
            Yii::$app->session->setFlash('success', 'Phase Deleted!!');
            return $this->redirect(['index']);
        }
    }


    protected function findModel($id)
    {
        if (($model = Phase::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
