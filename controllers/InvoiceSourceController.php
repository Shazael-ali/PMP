<?php

namespace app\controllers;

use app\enums\ContentStatus;
use app\models\InvoiceSource;
use app\models\InvoiceSourceSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * InvoiceSourceController implements the CRUD actions for InvoiceSource model.
 */
class InvoiceSourceController extends Controller
{


    /**
     * Lists all InvoiceSource models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new InvoiceSourceSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single InvoiceSource model.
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
     * Creates a new InvoiceSource model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new InvoiceSource();
        $model->created_by = Yii::$app->user->identity->firstname;
        if ($this->request->isPost) {


            if ($model->load($this->request->post())) {

                     $this->upload($model);
                     if ($model->file_image === null) {
                     Yii::$app->session->setFlash('error', 'Failed to upload Image file, Please Select Image');
                     } elseif($model->save()){
                     return $this->redirect(['view', 'id' => $model->id]);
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

    /**
     * Updates an existing InvoiceSource model.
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
            //   \var_dump($model->image);
            //   die();
             $this->upload($model);
             if ($model->file_image === null) {
             Yii::$app->session->setFlash('error', 'Failed to upload Image file, Please Select Image');
             } elseif($model->save()){
                 return $this->redirect(['view', 'id' => $model->id]);
             }
           $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing InvoiceSource model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
         $model=$this->findModel($id);
         $model->status = ContentStatus::DELETED->value;
         $model->save();
         Yii::$app->session->setFlash('success', $model->name.' '.'is successfly Deleted !!');
         return $this->redirect(['index']);
    }

    /**
     * Finds the InvoiceSource model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return InvoiceSource the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = InvoiceSource::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }



    //uplaod image in yii2

    private function upload($model)
    {

        $url = Yii::$app->uploader->uploadModel($model, 'image', ['InvoiceSource', date('Y'), date('m'), date('d')]);

        if ($url) {

        $model->file_image = $url;
        print_r($url);
        print_r($model->file_image);

        $model->save();
        }
    }
}
