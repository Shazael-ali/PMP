<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\InvoiceDetails;

/**
 * InvoiceDetailsSearch represents the model behind the search form of `app\models\InvoiceDetails`.
 */
class InvoiceDetailsSearch extends InvoiceDetails
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'invoice_id', 'qty', 'discount', 'tax', 'created_at', 'updated_at'], 'integer'],
            [['item', 'target', 'discount_rate', 'currency', 'created_by', 'updated_by'], 'safe'],
            [['rate', 'amount'], 'number'],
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
    public function search($params,$id)
    {
        $query = InvoiceDetails::find()->where(['invoice_id'=>$id]);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'invoice_id' => $this->invoice_id,
            'qty' => $this->qty,
            'discount' => $this->discount,
            'rate' => $this->rate,
            'amount' => $this->amount,
            'tax' => $this->tax,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'item', $this->item])
            ->andFilterWhere(['like', 'target', $this->target])
            ->andFilterWhere(['like', 'discount_rate', $this->discount_rate])
            ->andFilterWhere(['like', 'currency', $this->currency])
            ->andFilterWhere(['like', 'created_by', $this->created_by])
            ->andFilterWhere(['like', 'updated_by', $this->updated_by]);

        return $dataProvider;
    }
}
