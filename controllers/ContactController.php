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


    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new contact();
        $id = yii::$app->request->get('customer');
        if ($id !== null) {
            $model->customer_id = $id;
        }
        $model->status = ContentStatus::ACTIVE;
        $model->created_by = Yii::$app->user->identity->firstname;

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->validate()) {
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Contact is created successfly');

                    if (!empty($id)) {
                        // if the user create contact on customer page
                        return $this->redirect(['customer/view', 'id' => $id]);
                    } else {
                        // if user create contact on contact normal page
                        return $this->redirect(['view', 'id' => $model->id]);
                    }
                } else {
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


    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $customer = yii::$app->request->get('customer');
        $model->updated_by = Yii::$app->user->identity->firstname;
        if ($this->request->isPost && $model->load($this->request->post())) {
            if ($model->save()) {
                Yii::$app->session->setFlash('success', $model->name . ' Contact is Updated successfly');

                if ($customer) {
                    // if the user update contact on customer page
                    return $this->redirect(['customer/view', 'id' => $customer]);
                } else {
                    // if user create update on contact normal page
                    return $this->redirect(['view', 'id' => $id]);
                }
            } else {
                Yii::$app->session->setFlash('error', $model->name . 'Contact is UnUpdated!! , Check your Data');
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
        $model = $this->findModel($id);
        $customer = yii::$app->request->get('customer');
        $model->status = ContentStatus::DELETED;
        $model->save();
        Yii::$app->session->setFlash('success', $model->name . ' ' . 'is successfly Deleted !!');
        if ($customer) {
            return $this->redirect(['customer/view', 'id' => $customer]);
        } else {
            return $this->redirect(['index']);
        }
    }

    protected function findModel($id)
    {
        if (($model = contact::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
