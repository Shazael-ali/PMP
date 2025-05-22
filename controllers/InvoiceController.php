<?php

namespace app\controllers;

use Yii;
use app\models\Customer;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

use app\models\Invoice;
use app\models\InvoiceDetails;

use app\models\InvoiceSearch;
use app\models\InvoiceSource;
use app\models\Project;
use Mpdf\Mpdf;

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
    public function actionCreate($id = null)
    {
        $model = new Invoice();
        $model->created_by = Yii::$app->user->identity->firstname;
        // $model->invoice_number = $model->generateInvoiceNumber();
        // $model->invoice_number = 1;
        $model->invoice_number = $model->generateInvoiceNumber();
        $model->invoice_date = date("Y-m-d");
        $model->terms = 'Due on receipt';
        $model->status = 'draft';
        if ($id !== null) {
            $project = Project::findOne($id);
            if ($project) {
                $model->customer_id = $project->customer_id;
                $model->project_id = $project->id;

                $customer = Customer::findOne($project->customer_id);
                if ($customer && $customer->country_id) {
                    $invoiceSource = InvoiceSource::find()
                        ->where(['country_id' => $customer->country_id])
                        ->one();

                    if ($invoiceSource) {
                        $model->invoice_source_id = $invoiceSource->id;
                        if ($invoiceSource->country) {
                            $model->invoice_number = $model->generateInvoiceNumber($invoiceSource->country->code);
                        }
                    }
                }
            }
        }
        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {

                $model->total_amount = str_replace(',', '', $model->total_amount);
                $model->sub_total = str_replace(',', '', $model->sub_total);
                $model->tax = str_replace(',', '', $model->tax);
                // Get project name and services from POST request
                if ($model->save()) {
                    $project = isset($_POST['Invoice']['project']) ? $_POST['Invoice']['project'] : [];
                    $services = isset($_POST['Invoice']['services']) ? $_POST['Invoice']['services'] : [];



                    if (isset($project['target'])) {


                        $invoiceDetails = new InvoiceDetails();
                        $invoiceDetails->invoice_id = $model->id;
                        $invoiceDetails->item = $project['name'];
                        $invoiceDetails->rate = $project['rate'];
                        $invoiceDetails->currency = $project['currency'];
                        $model->currency = $project['currency'];
                        $model->save();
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
                if ($model->save()) {

                    $projectobject = isset($_POST['Invoice']['project']) ? $_POST['Invoice']['project'] : [];
                    $services = isset($_POST['Invoice']['services']) ? $_POST['Invoice']['services'] : [];

                    $newItems = [];
                    if ($projectobject) {
                        $newItems[] = $projectobject;
                    }
                    foreach ($services as $service) {
                        $newItems[] = $service;
                    }


                    $this->createInvoiceItem($newItems, $model);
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
    public function createInvoiceItem($newItems, $model) {
        foreach ($newItems as $item) {
            \Yii::$app->db->createCommand()->delete('invoice_details', [
                'invoice_id' => $model->id,
                'item' => $item['name']
            ])->execute();
        }
        foreach ($newItems as $item) {

            if (isset($item['target'])) {
                $invoiceDetail = new InvoiceDetails();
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

                $invoiceDetail->save();
            } else {
                \Yii::warning('Skipping item due to missing or invalid target: ' . json_encode($item));
            }
        }
    }
    // drop dep project
    public function actionProjectList() {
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
    public function actionCustomerFilter()
    {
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
    public function actionGetServices($project_id, $customer_id, $source_id)
    {
        $project = Project::findOne($project_id);
        $services = Invoice::getListOfServices($project_id);
        $taxInfo = $this->getTax($customer_id, $source_id);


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
        if (!empty($InvoiceSource->country->code) && 
            !empty($customer->country->code) && 
            ($InvoiceSource->country->code === $customer->country->code)) {
            
            $countryCode = $InvoiceSource->country->code;
            switch ($countryCode) {
                case 'LEB':
                    return [
                        'tax' => 11, 
                        'omit_tax' => $InvoiceSource->omit_tax
                    ];
                    break;
                    
                case 'UAE':
                    return [
                        'tax' => 5, 
                        'omit_tax' => $InvoiceSource->omit_tax
                    ];
                    break;
                    
                default:
                    return [
                        'tax' => $InvoiceSource->tax,
                        'omit_tax' => $InvoiceSource->omit_tax
                    ];
            }
        }
    
        return ['tax' => 0, 'omit_tax' => null];
    }
    public function actionGetInvoiceDetails($invoice_id, $project_id, $customer_id, $source_id)
    {
        $project = Project::findOne($project_id);
        $services = Invoice::getListOfServices($project_id);
        $invoiceDetails = Invoice::getListofInvoiceDetails($invoice_id);
        $taxInfo = $this->getTax($customer_id, $source_id);


        return $this->renderPartial('_services', [
            'services' => $services,
            'project' => $project,
            'invoiceDetails' => $invoiceDetails,
            'tax' => $taxInfo['tax'],
            'omit_tax' => $taxInfo['omit_tax']

        ]);
    }
    public function actionGetInvoiceSource($source_id)
    {
        $invoice_source = InvoiceSource::find()
            ->innerJoin('country', 'country.id = invoice_source.country_id')
            ->where(['invoice_source.id' => $source_id])
            ->one();
        //  if($invoice_source->country->code == 'LEB'){
        //     $invoiceNumber = Invoice::generateInvoiceNumber();
        //      return $this->asJson(['invoiceNumber' => $invoiceNumber]);

        //  }elseif($invoice_source->country->code == 'UAE'){
        //     $invoiceUaeNumber = Invoice::generateUaeInvoiceNumber();
        //    return $this->asJson(['invoiceNumber' => $invoiceUaeNumber]);
        //  }
        $invoiceUaeNumber = Invoice::generateInvoiceNumber($invoice_source->country->code);
        return $this->asJson(['invoiceNumber' => $invoiceUaeNumber]);
    }
    public function actionGeneratePdf($id)
    {

        $model = $this->findModel($id);

        $items = InvoiceDetails::find()->where(['invoice_id' => $model->id])->all();

        $image = (!empty($model->invoiceSource) && !empty($model->invoiceSource->file_image))
            ? $model->invoiceSource->getRelativeImagePath($model->invoiceSource->file_image)
            : '';

        $content = $this->renderPartial('_invoice_lb', [
            'model' => $model,
            'items' => $items,
            'image' => $image,
        ]);

        $pdf = new Mpdf(
            [
                'margin_left' => 5,
                'margin_right' => 5,
                'margin_top' => 10,
                'margin_bottom' => 10,
                'margin_header' => 0,
                'margin_footer' => 0,
            ]
        );

        $stylesheetPath = Yii::getAlias('@webroot/css/site.css');

        if (file_exists($stylesheetPath)) {
            $stylesheet = file_get_contents($stylesheetPath);
            $pdf->WriteHTML($stylesheet, \Mpdf\HTMLParserMode::HEADER_CSS);
        } else {
            throw new \Exception('CSS file not found: ' . $stylesheetPath);
        }

        $pdf->WriteHTML($content);

        // Output the PDF to browser or save it to a file
        $pdf->Output('InvoiceDocument.pdf', \Mpdf\Output\Destination::INLINE); // INLINE to display in browser, or FILE to save it

        // Disable Yii's layout rendering
        return $this->renderPartial('_invoice_lb', ['model' => $model]);
    }
}
