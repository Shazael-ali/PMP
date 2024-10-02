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
use app\models\InvoiceSource;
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
        $model->created_by = Yii::$app->user->identity->firstname;
        $model->invoice_number = $model->generateInvoiceNumber();
        $model->invoice_date = date("Y-m-d");
        $model->terms = 'Due on receipt';
        $model->status = 'draft';


        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $model->total_amount = str_replace(',', '', $model->total_amount);
                $model->sub_total = str_replace(',', '', $model->sub_total);
                $model->tax = str_replace(',', '', $model->tax);
                // Get project name and services from POST request
                if ($model->save()) {
                    $project = isset($_POST['Invoice']['project']) ? $_POST['Invoice']['project'] : [];
                    $services = isset($_POST['Invoice']['services']) ? $_POST['Invoice']['services'] : [];


                    echo '<pre>';
                    print_r($_POST['Invoice']);
                    echo '</pre>';


                    // Handling project details
                    if (isset($project['target'])) {


                        $invoiceDetails = new InvoiceDetails();
                        $invoiceDetails->invoice_id = $model->id;
                        $invoiceDetails->item = $project['name'];
                        $invoiceDetails->rate = $project['rate'];
                        $invoiceDetails->currency = $project['currency'];
                        $invoiceDetails->qty = $project['qty'];
                        $invoiceDetails->tax = $project['tax'];

                        $project['amount'] = str_replace(',', '', $project['amount']);
                        $invoiceDetails->amount = $project['amount'];
                        $invoiceDetails->discount = $project['discount'];
                        $invoiceDetails->created_by = Yii::$app->user->identity->firstname;
                        $invoiceDetails->target = $project['target'];
                        $invoiceDetails->discount_rate = $project['discount_rate'];
                        $invoiceDetails->description = $project['description'];

                        $invoiceDetails->save();
                    }

                    foreach ($services as $serviceName => $serviceDetails) {

                        echo $serviceName;
                        if (isset($serviceDetails['target'])) {

                            $invoiceDetails = new InvoiceDetails();
                            $invoiceDetails->invoice_id = $model->id;
                            $invoiceDetails->item = $serviceDetails['name'];
                            $invoiceDetails->rate = $serviceDetails['rate'];
                            $invoiceDetails->currency = $serviceDetails['currency'];
                            $invoiceDetails->qty = $serviceDetails['qty'];
                            $invoiceDetails->tax = $serviceDetails['tax'];

                            $serviceDetails['amount'] = str_replace(',', '', $serviceDetails['amount']);
                            $invoiceDetails->amount = $serviceDetails['amount'];

                            $invoiceDetails->discount = $serviceDetails['discount'];
                            $invoiceDetails->target = $serviceDetails['target'];
                            $invoiceDetails->discount_rate = $serviceDetails['discount_rate'];
                            $invoiceDetails->description = $serviceDetails['description'];
                            $invoiceDetails->created_by = Yii::$app->user->identity->firstname;
                            $invoiceDetails->save();
                        }
                    }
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
        if ($this->request->isPost) {

            if ($model->load($this->request->post())) {
                $model->total_amount = str_replace(',', '', $model->total_amount);
                $model->sub_total = str_replace(',', '', $model->sub_total);
                $model->tax = str_replace(',', '', $model->tax);
                if($model->save()){
                    //  echo '
                    //  <pre>';
                    // print_r($_POST['Invoice']);
                    // echo '</pre>';

                      //  $items = InvoiceDetails::find()->where(['invoice_id' => $model->id])->all();
                       // $existingItems = array_column($items, 'target'); // Get current items form database

                        // check if project and services are availble in post request
                        $projectobject = isset($_POST['Invoice']['project']) ? $_POST['Invoice']['project'] : [];
                        $services = isset($_POST['Invoice']['services']) ? $_POST['Invoice']['services'] : [];

                        //   echo'$projectrequesrData: <br>';
                        //   var_dump($projectobject);
                        //    echo'<br>';
                        //    var_dump($services);





                        $newItems = [];
                        if ($projectobject) {
                        $newItems[] = $projectobject;
                        }
                         foreach($services as $service){
                          $newItems[] = $service;

                         }


                          $this->createInvoiceItem($newItems,$model);

                        // Remove unchecked items (those in the database but not in the form submission)



                        // \Yii::$app->db->createCommand()->delete('invoice_details', [
                        // 'invoice_id' => $model->id,
                        // ])->execute();



                        // Add newly checked items (those in the form submission but not in the database)
                        // foreach ($newItems as $newItem) {
                        // \var_dump($newItems);
                        // //die();
                        // if (isset($newItem['name'])) {
                        // $invoiceDetail = new InvoiceDetails();
                        // $invoiceDetail->invoice_id = $model->id;
                        // $invoiceDetail->item = $newItem['name'];
                        // $invoiceDetail->rate = $newItem['rate'];
                        // $invoiceDetail->currency = $newItem['currency'];
                        // $invoiceDetail->qty = $newItem['qty'];

                        // $invoiceDetail->tax = $newItem['tax'];
                        // $serviceDetail['amount'] = str_replace(',', '', $newItem['amount']);
                        // $invoiceDetail->amount = $serviceDetail['amount'];
                        // $invoiceDetail->discount = $newItem['discount'];
                        // $invoiceDetail->target = $newItem['target'];
                        // $invoiceDetail->discount_rate = $newItem['discount_rate'];
                        // $invoiceDetail->description = $newItem['description'];
                        // $invoiceDetail->created_by = Yii::$app->user->identity->firstname;
                        // $invoiceDetail->updated_by = Yii::$app->user->identity->firstname;

                        // $invoiceDetail->save();
                        // }

                        // }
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

    // private function findService($name)
    // {
    //     $service = ProjectService::find()
    //         ->innerJoin('service', 'project_service.service_id = service.id')
    //         ->innerJoin('currency', 'project_service.currency_id = currency.id')
    //         ->where(['service.name' => $name])
    //         ->select([
    //             'service.name as name',
    //             'project_service.price',
    //             'currency.name as currency_name'
    //         ])->asArray()->one();
    //     \var_dump($service);
    //     $resultObject = (object) $service;
    //     \var_dump($resultObject);



    //     return $resultObject;
    // }
    // private function findProject($name)
    // {
    //     return Project::find()->where(['name' => $name])->one();
    // }

    public function createInvoiceItem($newItems,$model){


       foreach($newItems as $item){


          \Yii::$app->db->createCommand()->delete('invoice_details', [
           'invoice_id' => $model->id,
           'item' => $item['name']
           ])->execute();
       }
     var_dump($newItems);
     foreach($newItems as $item){

       if (isset($item['target'])) {

        // echo 'create new one';
             $invoiceDetail = new InvoiceDetails();
            //    echo 'invoiceDetails';
            //  var_dump($item);
             $invoiceDetail->invoice_id = $model->id;
             $invoiceDetail->item = $item['name'];
             $invoiceDetail->rate = $item['rate'];
             $invoiceDetail->currency = $item['currency'];
             $invoiceDetail->qty = $item['qty'];
             $invoiceDetail->tax = $item['tax'];
             $serviceDetail['amount'] = str_replace(',', '', $item['amount']);
             $invoiceDetail->amount = $serviceDetail['amount'];
             $invoiceDetail->discount = $item['discount'];
             $invoiceDetail->target = $item['target'];
             $invoiceDetail->discount_rate = $item['discount_rate'];
             $invoiceDetail->description = $item['description'];
             $invoiceDetail->created_by = Yii::$app->user->identity->firstname;
             $invoiceDetail->updated_by = Yii::$app->user->identity->firstname;
            //    echo 'end invoiceDetails';
             $invoiceDetail->save();

       } else {
       \Yii::warning('Skipping item due to missing or invalid target: ' . json_encode($item));
       }

    }
  //die;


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

   // customer filtered by country
   public function actionCustomerFilter(){
     Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
     $out = [];

     if (isset($_POST['depdrop_parents'])) {
     $parents = $_POST['depdrop_parents'];
     if ($parents != null) {
     $source = $parents[0];

     $out = Customer::getCustomersByCountry($source);
     return ['output' => $out, 'selected' => ''];
     }
     }

     return ['output' => '', 'selected' => ''];

   }


// ajax requests
    public function actionGetServices($project_id,$customer_id,$source_id)
    {
        $project = Project::findOne($project_id);
        $services = Invoice::getListOfServices($project_id);
        $taxInfo = $this->getTax($customer_id ,$source_id);


        return $this->renderPartial('_services', [
            'services' => $services,
            'project' => $project,
            'tax' => $taxInfo['tax'],
            'omit_tax' => $taxInfo['omit_tax']

        ]);
    }

       public function getTax($customer_id, $source_id)
       {

       $customer = Customer::findOne($customer_id);
       $InvoiceSource = InvoiceSource::findOne($source_id);


       if (!empty($InvoiceSource->country->name) && !empty($customer->country->name)) {

       return ($InvoiceSource->country->name === $customer->country->name)
       ? [
       'tax' => $InvoiceSource->tax,
       'omit_tax' => $InvoiceSource->omit_tax
       ]
       : ['tax' => 0, 'omit_tax' => null];
       }

       // Default return if country names are not available
       return ['tax' => 0, 'omit_tax' => null];
       }


    public function actionGetInvoiceDetails($invoice_id, $project_id,$customer_id ,$source_id)
    {
        $project = Project::findOne($project_id);
        $services = Invoice::getListOfServices($project_id);
        $invoiceDetails = Invoice::getListofInvoiceDetails($invoice_id);
           $taxInfo = $this->getTax($customer_id ,$source_id);


        return $this->renderPartial('_services', [
            'services' => $services,
            'project' => $project,
            'invoiceDetails' => $invoiceDetails,
             'tax' => $taxInfo['tax'],
             'omit_tax' => $taxInfo['omit_tax']

        ]);
    }
}
