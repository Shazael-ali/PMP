<?php

namespace app\controllers;

use app\enums\ProjectStatus;
use app\models\Customer;
use app\models\Project;
use app\models\ProjectHistory;
use app\models\ProjectSearch;
use app\models\Quotation;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ProjectController implements the CRUD actions for Project model.
 */
class ProjectController extends Controller
{

    public function actionIndex()
    {
        $searchModel = new ProjectSearch();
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

    public function actionCreate($quotationId = null)
    {
        $model = new Project();
        $quotation = Quotation::findOne($quotationId);
        if ($quotation) {
           $customerSelected = Customer::findOne($quotation->customer_id);
        }
        $customer = yii::$app->request->get('customer');

        if ($customer !== null) {
            $model->customer_id = $customer;
        }
        $model->status = ProjectStatus::ONHOLD->value;
        $model->created_by = yii::$app->user->identity->firstname;

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->validate()) {

                if ($this->checkAvailble($model) > 0) {
                    Yii::$app->session->setFlash('error', 'Project already Exists!!!');
                    $model->customer_id = '';
                    $model->quotation_id = '';
                    $model->name = '';
                    $model->curn_phase = '';
                } else {

                    if ($model->save()) {
                        $this->setprojectHistory($model);
                        Yii::$app->session->setFlash('success', 'Successfully Created!!');
                        return $this->redirect(['..\customer\view', 'id' => $model->customer->id]);
                    }
                }
            }
        }
        return $this->render('create', [
            'model' => $model,
            'quotation' => $quotation ?? null,
            'customerSelected' => $customerSelected ?? null,
        ]);
    }


    public function actionUpdate($id)
    {

        $model = $this->findModel($id);
        $model->setScenario('update');
        $customer = yii::$app->request->get('customer');

        if ($customer !== null) {
            $model->customer_id = $customer;
        }
        $model->updated_by = yii::$app->user->identity->firstname;

        if ($this->request->isPost && $model->load($this->request->post())) {
            // Check the status and update the dates
            $this->checkDates($model);
            if ($model->validate()) {
                if ($model->save()) {
                    $this->setprojectHistory($model);
                    yii::$app->session->setFlash('success', $model->name . ' Project is Updated');
                    return $this->redirect(['view', 'id' => $model->id, 'customer' => $customer]);
                } else {
                    yii::$app->session->setFlash('error', 'Unsuccessfully Updated ');
                }
            } else {
                // Check the validation errors
                yii::$app->session->setFlash('error', 'Unsuccessfully Updated ');
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $customer = yii::$app->request->get('customer');

        if ($this->findModel($id)) {
            $model = Project::find()->where(['id' => $id])->one();
            $model->status = ProjectStatus::CANCLED;
            $model->save();
            Yii::$app->session->setFlash('success', 'your Project is Canceld!!');

            if ($customer != null) {

                return $this->redirect(['customer/view', 'id' => $model->customer->id]);
            }
            return $this->redirect(['view', 'id' => $model->id]);
        }
    }



    // check if is already this project for this customer with a type is available
    private function checkAvailble($model)
    {
        return Customer::find()
            ->innerJoin('quotation', 'quotation.customer_id = customer.id')
            ->innerJoin('quotation_type', 'quotation_type.id = quotation.quotation_type_id')
            ->innerJoin('project', 'project.quotation_id = quotation.id')
            ->where(['customer.id' => $model->customer_id, 'quotation.id' => $model->quotation_id])
            ->count();
    }
    // check the status date
    private function checkDates($model)
    {
        if ($model->status === ProjectStatus::START->value && empty($model->start_date)) {
            $model->start_date = date('Y-m-d');
        } elseif ($model->status === ProjectStatus::CLOSED->value && empty($model->end_date)) {
            $model->end_date = date('Y-m-d');
        } elseif ($model->status === ProjectStatus::ONHOLD->value) {
            if (!empty($model->start_date) && !empty($model->end_date)) {
                $model->end_date = '';
            }
        }
    }
    // create project hisory
    private function setprojectHistory($model)
    {
        $history = new ProjectHistory();
        $history->project_id = $model->id;
        $history->phase = $model->curn_phase;
        $history->status = $model->status;
        $history->created_by = yii::$app->user->identity->firstname;
        $history->save();
    }
    protected function findModel($id)
    {
        if (($model = Project::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    // depDrop Quotation list
    public function actionQuotationList()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = [];

        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $customer_id = $parents[0];
                $out = Quotation::getQuotationListByCustomer($customer_id);
                return ['output' => $out, 'selected' => ''];
            }
        }

        return ['output' => '', 'selected' => ''];
    }
    // drop dep for phases
    public function actionPhases()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = [];

        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if (!empty($parents)) {

                $customer_id = (!empty($parents[0])) ? $parents[0] : null;
                $quotation_id = (!empty($parents[1])) ? $parents[1] : null;
                if ($customer_id !== null && $quotation_id !== null) {
                    $out = Quotation::getQuotationPhaseList($customer_id, $quotation_id);
                    return ['output' => $out, 'selected' => ''];
                }
            }
        }

        return ['output' => '', 'selected' => ''];
    }
}
