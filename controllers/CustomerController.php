<?php

namespace app\controllers;

use app\enums\ContentStatus;
use app\models\Contact;
use app\models\Customer;
use app\models\CustomerSearch;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class CustomerController extends Controller
{
    public function actionIndex()
    {

        $searchModel = new CustomerSearch();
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
        $model = new Customer();
        $modelContact = new Contact();
        
        $model->status = ContentStatus::ACTIVE;
        $model->created_by = Yii::$app->user->identity->firstname;
        $model->lead = 1;
        
        $modelContact->status = ContentStatus::ACTIVE;
        $modelContact->created_by = Yii::$app->user->identity->firstname;
        
        if ($this->request->isPost) {
            $model->load($this->request->post());
            $modelContact->load($this->request->post());
            
            if ($model->validate() && $model->save()) {
                if (!empty($modelContact->name)) {
                    $modelContact->customer_id = $model->id;
                    $modelContact->save();
                }
                
                Yii::$app->session->setFlash('success', 'Customer is created successfully');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                Yii::$app->session->setFlash('error', 'Customer cannot be created, please check the fields');
            }
        } else {
            $model->loadDefaultValues();
        }
        
        return $this->render('create', [
            'model' => $model,
            'modelContact' => $modelContact,
            'isUpdate' => false,
            'isCreated' => true
        ]);
    }
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $model->updated_by = Yii::$app->user->identity->firstname;
        if ($this->request->isPost && $model->load($this->request->post())) {
            if ($model->save()) {
                Yii::$app->session->setFlash('success', $model->name . ' Customer is Updated successfly');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                Yii::$app->session->setFlash('error', $model->name . 'Customer is UnUpdated!! , Check your Data');
                return $this->render('update', [
                    'model' => $model,
                ]);
            }
        }

        return $this->render('update', [
            'model' => $model
        ]);
    }
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->status = ContentStatus::DELETED;
        $model->save();
        Yii::$app->session->setFlash('success', $model->name . ' ' . 'is successfly Deleted !!');
        return $this->redirect(['index']);
    }
    protected function findModel($id)
    {
        if (($model = Customer::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
