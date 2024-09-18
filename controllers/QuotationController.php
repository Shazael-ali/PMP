<?php

namespace app\controllers;

use app\enums\ContentStatus;
use app\enums\QuotationStatus;
use app\models\Customer;
use app\models\Quotation;
use app\models\QuotationSearch;
use app\models\QuotationType;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * QuotationController implements the CRUD actions for Quotation model.
 */
class QuotationController extends Controller
{


    /**
     * Lists all Quotation models.
     *
     * @return string
     */
    public function actionIndex()
    {
        // $model = $this->statusFilter();
        // return $this->render('index', ['model' => $model]);
         $searchModel = new QuotationSearch();
         $dataProvider = $searchModel->search($this->request->queryParams);

         return $this->render('index', [
         'searchModel' => $searchModel,
         'dataProvider' => $dataProvider,
         ]);
    }

    private function statusFilter()
    {
        $quotationStatus = Yii::$app->request->get('status');
        $customerId = Yii::$app->request->get('customer');

        $query = Quotation::find();

        if ($quotationStatus !== null) {
            if ($quotationStatus === 'pending') {
                $query->where(['status' => QuotationStatus::PENDING]);
            } elseif ($quotationStatus === 'accepted') {
                $query->where(['status' => QuotationStatus::ACCEPTED]);
            } elseif ($quotationStatus === 'rejected') {
                $query->where(['status' => QuotationStatus::REJECTED]);
            }
        }

        if ($customerId !== null) {
            $query->andWhere(['customer_id' => $customerId]);
        }

        $model = $query->all();

        return $model;
    }

    public function actionView($id)
    {
        $customer = yii::$app->request->get('customer');
        return $this->render('view', [
            'model' => $this->findModel($id),
            'customer' => $customer
        ]);
    }


    public function actionCreate()
    {
        $model = new Quotation();

        //for dropdown in customer page
        $customer = yii::$app->request->get('customer');
        $model->created_by = Yii::$app->user->identity->firstname;
        $model->status = QuotationStatus::PENDING;

        if ($customer !== null) {
            $model->customer_id = $customer;
        }

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->validate()) {
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Quotation is created successfly');
                    return $this->redirect(['view', 'id' => $model->id, 'customer' => $customer]);
                } else {
                    Yii::$app->session->setFlash('Faild', 'Quotation cant not created ,please check field');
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
        //check if customer user send it on url
        $customer = yii::$app->request->get('customer');

        if ($customer !== null) {
            $model->customer_id = $customer;
        }

        $model->updated_by = Yii::$app->user->identity->firstname;
        if ($this->request->isPost && $model->load($this->request->post())) {
            if ($model->save()) {
                Yii::$app->session->setFlash('success', ' Quotation is Updated successfly');
                return $this->redirect(['view', 'id' => $model->id, 'customer' => $customer]);
            } else {
                Yii::$app->session->setFlash('error', ' Quotation is UnUpdated!! , Check your Data');
                return $this->render('update', [
                    'model' => $model,
                    'customer' => $customer
                ]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'customer' => $customer
        ]);
    }


    // public function actionDelete($id)
    // {
    //     $model = $this->findModel($id);
    //     $model->status = ContentStatus::DELETED;
    //     $model->save();
    //     Yii::$app->session->setFlash('success', 'is successfly Deleted !!');
    //     return $this->redirect(['index']);
    // }


    protected function findModel($id)
    {
        if (($model = Quotation::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
