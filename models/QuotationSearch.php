<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Quotation;
use Yii;

/**
 * QuotationSearch represents the model behind the search form of `app\models\Quotation`.
 */
class QuotationSearch extends Quotation
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id',  'created_at', 'updated_at'], 'integer'],
            [['curn_reference', 'status', 'created_by', 'updated_by','customer_id', 'quotation_type_id','amount'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */

        private function filtering()
        {
        $customer = Yii::$app->request->get('customer');
        $status = yii::$app->request->get('status');
        $query = Quotation::find();
        if($customer!== null){
           $query->andWhere(['customer_id'=>$customer]);
        }
        if($status){
            $query->andwhere(['quotation.status'=>$status]);
        }
        return $query;
        }
    public function search($params)
    {
        $query = $this->filtering();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20, 
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ]
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
         $query->joinWith('customer');
         $query->joinWith('quotationType');



        $query
            ->andFilterWhere(['like','quotation.id',$this->id])
            ->andFilterWhere(['like','amount',$this->amount])
            ->andFilterWhere(['like','quotation.id',$this->id])
            ->andFilterWhere(['like','quotation_type.name', $this->quotation_type_id])
            ->andFilterWhere(['like','customer.name',$this->customer_id])
            ->andFilterWhere(['like', 'curn_reference', $this->curn_reference])
            ->andFilterWhere(['like', 'quotation.status', $this->status])
            ->andFilterWhere(['like', 'created_by', $this->created_by])
            ->andFilterWhere(['like', 'updated_by', $this->updated_by]);

        return $dataProvider;
    }

    public function searchQuotationbyCustomer($params,$customer){

          $query = Quotation::find()->where(['customer_id'=>$customer]);
            $dataProvider = new ActiveDataProvider([
            'query' => $query,
            ]);

            $this->load($params);

            if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
            }
            $query->joinWith('customer');
            $query->joinWith('quotationType');



            $query
            ->andFilterWhere(['like','quotation.id',$this->id])
            ->andFilterWhere(['like','amount',$this->amount])
            ->andFilterWhere(['like','quotation.id',$this->id])
            ->andFilterWhere(['like','quotation_type.name', $this->quotation_type_id])
            ->andFilterWhere(['like','customer.name',$this->customer_id])
            ->andFilterWhere(['like', 'curn_reference', $this->curn_reference])
            ->andFilterWhere(['like', 'quotation.status', $this->status])
            ->andFilterWhere(['like', 'created_by', $this->created_by])
            ->andFilterWhere(['like', 'updated_by', $this->updated_by]);

            return $dataProvider;
    }

}
