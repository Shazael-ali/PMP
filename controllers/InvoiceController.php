<?php

namespace app\controllers;

use Yii;
use app\models\Customer;
use app\models\CustomerSearch;
use app\models\Address;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

use app\base\Model;
use app\models\Invoice;
use app\models\InvoiceDetails;
use app\models\InvoiceDetailsSearch;
use app\models\InvoiceSearch;
use app\models\Project;
use app\models\ProjectService;
use app\models\Service;
use Exception;
use yii\web\Response;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;

/**
 * InvoiceController implements the CRUD actions for Invoice model.
 */
class InvoiceController extends Controller
{


    public function actionIndex()
    {
        $searchModel = new InvoiceSearch();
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
        $model = new Invoice();
        $model->created_by =Yii::$app->user->identity->firstname;
        $model->invoice_number = $model->generateInvoiceNumber();
        $model->invoice_date = date("Y-m-d");
        $model->terms='Due on receipt';
        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {

                // Get project name and services from POST request
                $project = isset($_POST['Invoice']['project']) ? $_POST['Invoice']['project'] : [];
                $services = isset($_POST['Invoice']['services']) ? $_POST['Invoice']['services'] : [];


                 echo '<pre>';
                   print_r($_POST['Invoice']);
                 echo'</pre>';



                // Handling project details
                if (isset($project['name'])) {
                    $projectObject = $this->findProject($project['name']);

                    $invoiceDetails = new InvoiceDetails();
                    $invoiceDetails->invoice_id = $model->id;
                    $invoiceDetails->item = $project['name'];
                    $invoiceDetails->rate = $project['rate'];
                    $invoiceDetails->currency = $projectObject->quotation->getLatestVersion()->currency->name;
                    $invoiceDetails->qty = $project['qty'];
                    $invoiceDetails->tax = $project['tax'];

                    $project['amount'] = str_replace(',', '', $project['amount']);
                    $invoiceDetails->amount = $project['amount'];
                    $invoiceDetails->discount = $project['discount'];
                    $invoiceDetails->created_by =Yii::$app->user->identity->firstname;
                    $invoiceDetails->save();

                }

                foreach ($services as $serviceName => $serviceDetails){

                echo $serviceName;
                if(isset($serviceDetails['name'])){
                       $service = $this->findService($serviceDetails['name']);
                       $invoiceDetails = new InvoiceDetails();
                        $invoiceDetails->invoice_id = $model->id;
                        $invoiceDetails->item = $serviceDetails['name'];
                        $invoiceDetails->rate = $serviceDetails['rate'];
                        $invoiceDetails->currency = $service->currency_name;
                        $invoiceDetails->qty = $serviceDetails['qty'];
                        $invoiceDetails->tax = $serviceDetails['tax'];

                        $serviceDetails['amount'] = str_replace(',', '', $project['amount']);
                        $invoiceDetails->amount = $serviceDetails['amount'];
                        $invoiceDetails->discount = $serviceDetails['discount'];
                        $invoiceDetails->created_by =Yii::$app->user->identity->firstname;
                        $invoiceDetails->save();
                }
                }

                // Handling service details
                // if ($services) {
                //     foreach ($model->services as $service) {
                //         $service = $this->findService($service);

                //         if ($service) {

                //             $invoiceDetails = new InvoiceDetails();
                //             $invoiceDetails->invoice_id = $model->id;
                //             $invoiceDetails->item = $service->name;
                //             $invoiceDetails->rate = $service->price;

                //             $invoiceDetails->currency = $service->currency_name;
                //             $invoiceDetails->qty = '1';
                //             $invoiceDetails->created_by =Yii::$app->user->identity->firstname;
                //             $invoiceDetails->save();
                //         }
                //     }
                // }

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
        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {


                $items = InvoiceDetails::find()->where(['invoice_id' => $model->id])->all();
                $existingItems = array_column($items, 'item'); // Get current items form database


                // check if project and services are availble in post request
                $projectName = isset($_POST['Invoice']['project']) ? $_POST['Invoice']['project'] : [];
                $services = isset($_POST['Invoice']['services']) ? $_POST['Invoice']['services'] : [];

                  echo '
                  <pre>';
                   print_r($_POST['Invoice']);
                 echo'</pre>';
                 var_dump($_POST['Invoice']);


                // Combine project name and services into a single array
                $newItems = [];
                if ($projectName) {
                    $newItems[] = $projectName;
                }
                // add array of services in array of newItems
                $newItems = array_merge($newItems, $services);
                  var_dump($projectName);
                  die();
                // Remove unchecked items (those in the database but not in the form submission)
                foreach ($items as $item) {
                    if (!in_array($item->item, $newItems)) {
                        \Yii::$app->db->createCommand()->delete('invoice_details', [
                            'invoice_id' => $model->id,
                            'item' => $item->item
                        ])->execute();
                    }
                }

                // Add newly checked items (those in the form submission but not in the database)
                foreach ($newItems as $newItem) {
                    if (!in_array($newItem, $existingItems)) {

                        $invoiceDetail = new InvoiceDetails();
                        $invoiceDetail->invoice_id = $model->id;
                        $invoiceDetail->item = $newItem;
                        $invoiceDetail->created_by =Yii::$app->user->identity->firstname;
                        $invoiceDetail->updated_by =Yii::$app->user->identity->firstname;
                        // Retrieve pricing information for both project and services to get the model object for each them
                        if ($newItem === $projectName) {
                            $project = Project::findOne(['name' => $newItem]);
                            $invoiceDetail->rate = $project ? $project->quotation->getLatestVersion()->amount : null;
                            $invoiceDetail->currency = $project->quotation->getLatestVersion()->currency->name;


                        } else {

                            $service = $this->findService($newItem);
                            $invoiceDetail->rate = $service ? $service->price : null;
                            $invoiceDetail->currency = $service->currency_name;

                        }
                        $invoiceDetail->qty = 1;
                        $invoiceDetail->save();
                    }
                }

                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }


    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Invoice::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    private function findService($name)
    {
        $service = ProjectService::find()
            ->innerJoin('service', 'project_service.service_id = service.id')
            ->innerJoin('currency', 'project_service.currency_id = currency.id')
            ->where(['service.name' => $name])
            ->select([
                'service.name as name',
                'project_service.price',
                'currency.name as currency_name'
            ])->asArray()->one();
            \var_dump($service);
            $resultObject = (object) $service;
             \var_dump($resultObject);



              return $resultObject;
    }
    private function findProject($name)
    {
        return Project::find()->where(['name' => $name])->one();
    }


    // drop dep project
    public function actionProjectList()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = [];

        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $customer_id = $parents[0];
                $out = Invoice::getlistOfProject($customer_id);
                return ['output' => $out, 'selected' => ''];
            }
        }

        return ['output' => '', 'selected' => ''];
    }

    public function actionGetServices($project_id)
    {
        $project = Project::findOne($project_id);
        $services = Invoice::getListOfServices($project_id);


        return $this->renderPartial('_services', [
            'services' => $services,
            'project' => $project

        ]);
    }

    public function actionGetInvoiceDetails($invoice_id, $project_id)
    {
        $project = Project::findOne($project_id);
        $services = Invoice::getListOfServices($project_id);
        $invoiceDetails = Invoice::getListofInvoiceDetails($invoice_id);
        return $this->renderPartial('_services', [
            'services' => $services,
            'project' => $project,
            'invoiceDetails' => $invoiceDetails
        ]);
    }
}
