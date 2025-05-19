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


    public function actionIndex()
    {
        $searchModel = new InvoiceSourceSearch();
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


    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->updated_by = Yii::$app->user->identity->firstname;
        $oldImagePath = $model->file_image;

        if ($this->request->isPost && $model->load($this->request->post()) && $model->validate()) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if ($model->image !== null) {
                    $url = Yii::$app->uploader->uploadModel($model, 'image', ['InvoiceSource', date('Y'), date('m'), date('d')]);
                    if ($url) {
                        $model->file_image = $url;
                    } else {
                        $model->file_image = $oldImagePath;
                    }
                } else {
                    $model->file_image = $oldImagePath;
                }

                if ($model->save()) {
                    $transaction->commit();
                    Yii::$app->session->setFlash('success', 'Record updated successfully.');
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::error('Error updating record: ' . $e->getMessage());
                Yii::$app->session->setFlash('error', 'Error updating record.');
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    private function upload($model)
    {
        if ($model->image === null) {
            return false;
        }

        $url = Yii::$app->uploader->uploadModel($model, 'image', ['InvoiceSource', date('Y'), date('m'), date('d')]);
        if ($url) {
            $model->file_image = $url;
            return true;
        }
        return false;
    }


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


   //Uplode Image For each invoice resource

//    private function upload($model)
//     {

//         $url = Yii::$app->uploader->uploadModel($model, 'image', ['InvoiceSource', date('Y'), date('m'), date('d')]);

//             $model->file_image = $url;
//             $model->save();
//     }
}
