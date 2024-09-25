<?php

namespace app\controllers;

use app\enums\ContentStatus;
use app\models\Contact;
use app\models\ContactSearch;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ContactController implements the CRUD actions for contact model.
 */
class ContactController extends Controller
{
    /**
     * @inheritDoc
     */

    /**
     * Lists all contact models.
     *
     * @return string
     */
    public function actionIndex($customer = null)
    {



         $searchModel = new ContactSearch();
         $dataProvider = $searchModel->search($this->request->queryParams);

         return $this->render('index', [
         'searchModel' => $searchModel,
         'dataProvider' => $dataProvider,
         'customer' => $customer,
         ]);
    }

    /**
     * Displays a single contact model.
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
     * Creates a new contact model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new contact();
           $id = yii::$app->request->get('customer');
           if ($id !== null) {
           $model->customer_id = $id;
           }
        $model->status=ContentStatus::ACTIVE;
        $model->created_by =Yii::$app->user->identity->firstname;

        if ($this->request->isPost) {
        if ($model->load($this->request->post()) && $model->validate()) {
        if($model->save()){
        Yii::$app->session->setFlash('success', 'Contact is created successfly');
        //return $this->redirect(['view', 'id' => $model->id,'customer'=>$id]);
          return $this->redirect(['customer/view', 'id' => $id]);
        }else{
        Yii::$app->session->setFlash('error', 'Contact cant not created ,please check field');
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

    /**
     * Updates an existing contact model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
       $model = $this->findModel($id);
       $customer = yii::$app->request->get('customer');
       $model->updated_by =Yii::$app->user->identity->firstname;
       if ($this->request->isPost && $model->load($this->request->post()) ) {
       if($model->save()){
       Yii::$app->session->setFlash('success', $model->name.' Contact is Updated successfly');
       return $this->redirect(['customer/view', 'id' => $customer]);
       }else{
       Yii::$app->session->setFlash('error', $model->name.'Contact is UnUpdated!! , Check your Data');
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
     * Deletes an existing contact model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
      $model=$this->findModel($id);
      $customer=yii::$app->request->get('customer');
      $model->status=ContentStatus::DELETED;
      $model->save();
      Yii::$app->session->setFlash('success', $model->name.' '.'is successfly Deleted !!');
      return $this->redirect(['customer/view','id'=>$customer]);
    }

    /**
     * Finds the contact model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return contact the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = contact::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
