<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Project;
use Yii;

/**
 * ProjectSearch represents the model behind the search form of `app\models\Project`.
 */
class ProjectSearch extends Project
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'updated_at'], 'integer'],
            [['name', 'curn_phase', 'description', 'start_date', 'end_date', 'status', 'created_by', 'updated_by', 'customer_id', 'quotation_id', 'created_at', 'curn_phase'], 'safe'],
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
        $query = Project::find();
        if ($customer) {
            $query->andWhere(['project.customer_id' => $customer]);
        }
        if ($status) {
            $query->andWhere(['project.status' => $status]);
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
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        $query->joinWith('customer');
        $query->joinWith('quotation');

        // grid filtering conditions
        $query->andFilterWhere([
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'project.id', $this->id])
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'curn_phase', $this->curn_phase])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'project.status', $this->status])
            ->andFilterWhere(['like', 'created_by', $this->created_by])
            ->andFilterWhere(['like', 'updated_by', $this->updated_by])
            ->andFilterWhere(['like', 'customer.name', $this->customer_id])
            ->andFilterWhere(['like', 'project.created_at', $this->created_at])
            ->andFilterWhere(['like', 'curn_phase', $this->curn_phase])
            ->andFilterWhere(['like', 'quotation.curn_reference', $this->quotation_id]);

        return $dataProvider;
    }

    public function searchbyCustomer($params, $customer)
    {

        $query = Project::find()->where(['project.customer_id' => $customer]);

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
        $query->joinWith('customer');
        $query->joinWith('quotation');

        // grid filtering conditions
        $query->andFilterWhere([

            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            //  'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'project.id', $this->id])
            ->andFilterWhere(['like', 'project.status', $this->status])
            ->andFilterWhere(['like', 'project.name', $this->name])
            ->andFilterWhere(['like', 'created_by', $this->created_by])
            ->andFilterWhere(['like', 'updated_by', $this->updated_by])
            ->andFilterWhere(['like', 'customer.name', $this->customer_id])
            ->andFilterWhere(['like', 'project.created_at', $this->created_at])
            ->andFilterWhere(['like', 'curn_phase', $this->curn_phase])
            ->andFilterWhere(['like', 'quotation.curn_reference', $this->quotation_id]);

        return $dataProvider;
    }
}
