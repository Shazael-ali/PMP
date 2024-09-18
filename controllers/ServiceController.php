<?php

namespace app\controllers;

use app\enums\ContentStatus;
use app\models\Service;
use app\models\ServiceSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ServiceController implements the CRUD actions for Service model.
 */
class ServiceController extends Controller
{


    /**
     * Lists all Service models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ServiceSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Service model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Service model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Service();
        $model->status = ContentStatus::ACTIVE;
         $model->created_by = Yii::$app->user->identity->firstname;
        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {

                 if($model->validate()){
                 if ($model->save()) {
                 Yii::$app->session->setFlash('success', $model->name.' is created successfly');
                       return $this->redirect(['view', 'id' => $model->id]);
                 } else {
                 Yii::$app->session->setFlash('Faild', $model->name.' cant not created ,please check field');
                 return $this->render('create', [
                 'model' => $model,
                 ]);
                 }
                 }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Service model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
        public function actionUpdate($id)
        {
        $model = $this->findModel($id);

        $model->updated_by = Yii::$app->user->identity->firstname;
        if ($this->request->isPost && $model->load($this->request->post()) && $model->validate()) {
        if ($model->save()) {
        Yii::$app->session->setFlash('success', $model->name . ' is Updated successfly');
        return $this->redirect(['view', 'id' => $model->id]);
        } else {
        Yii::$app->session->setFlash('error', $model->name . ' is UnUpdated!! , Check your Data');
        return $this->render('update', [
        'model' => $model,
        ]);
        }
        }

        return $this->render('update', [
        'model' => $model,
        ]);
        }

    /**
     * Deletes an existing Service model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
    $model = $this->findModel($id);
    $model->status = ContentStatus::DELETED;
    $model->save();
    Yii::$app->session->setFlash('success', $model->name . ' ' . 'is successfly Deleted !!');
    return $this->redirect(['index']);
    }

    /**
     * Finds the Service model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Service the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Service::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
