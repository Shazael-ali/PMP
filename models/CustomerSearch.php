<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Customer;
use Yii;

/**
 * CustomerSearch represents the model behind the search form of `app\models\Customer`.
 */
class CustomerSearch extends Customer
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id',  'created_at', 'updated_at'], 'integer'],
            [['name', 'code', 'status', 'created_by', 'updated_by', 'business_id', 'lead'], 'safe'],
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
        $lead = Yii::$app->request->get('lead');
        $query = Customer::find();

        if ($lead === '1') {
            $query->andWhere(['lead' => '1']);
        } elseif ($lead === '0') {
            $query->andWhere(['lead' => '0']);
        }

        return $query;
    }
    public function search($params)
    {
        $query = $this->filtering();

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
        $query->joinWith('business');

        if (!empty($this->lead)) {
            if (strcasecmp($this->lead, 'lead') === 0) {
                $query->andFilterWhere(['lead' => 1]);
            } elseif (strcasecmp($this->lead, 'customer') === 0) {
                $query->andFilterWhere(['lead' => 0]);
            }
        }

        // grid filtering conditions
        $query->andFilterWhere([
            //'id' => $this->id,

            //'business_id' => $this->business_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query
            ->andFilterWhere(['like', 'customer.id', $this->id])
            ->andFilterWhere(['like', 'customer.name', $this->name])
            ->andFilterWhere(['like', 'code', $this->code])
            ->andFilterWhere(['like', 'status', $this->status])

            ->andFilterWhere(['like', 'business_type.name', $this->business_id])
            ->andFilterWhere(['like', 'created_by', $this->created_by])
            ->andFilterWhere(['like', 'updated_by', $this->updated_by]);

        return $dataProvider;
    }
}
