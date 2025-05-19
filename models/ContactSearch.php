<?php

namespace app\models;

use app\enums\ContentStatus;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Contact;
use Yii;

/**
 * ContactSearch represents the model behind the search form of `app\models\Contact`.
 */
class ContactSearch extends Contact
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['name', 'email', 'job_position', 'phone', 'status', 'created_by', 'updated_by', 'customer_id', 'created_at', 'updated_at'], 'safe'],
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
    //  private function filterbyCustomer()
    //     {
    //         $customer = Yii::$app->request->get('customer');
    //         $query = Contact::find(); // This should reference the Contact model

    //         if ($customer !== null) {
    //             $query->andWhere(['customer_id' => $customer, 'status' => ContentStatus::ACTIVE]);
    //         } else {
    //             $query->andWhere(['status' => ContentStatus::ACTIVE]);
    //         }

    //         return $query;
    //     }

    public function search($params)
    {
        $customer = Yii::$app->request->get('customer');
        //   var_dump($customer); // Add this line to inspect the value of $customer
        //   die;
        $query = Contact::find();
        if ($customer !== null) {
            $query->andWhere(['contact.customer_id' => $customer]);
        }



        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // Use the correct relation method name 'customer'
        $query->joinWith('customer');

        $query->andFilterWhere(['updated_at' => $this->updated_at])
            ->andFilterWhere(['like', 'contact.id', $this->id])
            ->andFilterWhere(['like', 'contact.name', $this->name])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'job_position', $this->job_position])
            ->andFilterWhere(['like', 'contact.phone', $this->phone])
            ->andFilterWhere(['like', 'contact.status', $this->status])
            ->andFilterWhere(['like', 'customer.name', $this->customer_id]) // Adjust this if needed
            ->andFilterWhere(['like', 'contact.created_at', $this->created_at])
            ->andFilterWhere(['like', 'contact.created_by', $this->created_by])
            ->andFilterWhere(['like', 'updated_by', $this->updated_by]);

        return $dataProvider;
    }
    public function searchContactByoneCustomer($params, $customer)
    {
        $query = Contact::find()->where(['customer_id' => $customer]);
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

        $query->andFilterWhere(['like', 'contact.name', $this->name])
            ->andFilterWhere(['like', 'job_position', $this->job_position])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'contact.phone', $this->phone])
            ->andFilterWhere(['like', 'contact.created_at', $this->created_at])
            ->andFilterWhere(['like', 'contact.status', $this->status]);
        return $dataProvider;
    }
}
