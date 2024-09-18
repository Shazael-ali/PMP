<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Version;
use yii\db\Expression;

/**
 * VersionSearch represents the model behind the search form of `app\models\Version`.
 */
class VersionSearch extends Version
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['reference', 'description', 'pdf_file', 'status', 'created_by', 'updated_by','currency_id', 'quotation_id', 'duration', 'created_at', 'updated_at','amount'], 'safe'],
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
    public function currency(){

    }
    public function search($params,$quotation)
    {
        $query = Version::find()->where(['quotation_id'=>$quotation]);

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
        $query->joinWith('currency');
        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            // // 'currency_id' => $this->currency_id,
            // 'quotation_id' => $this->quotation_id,
            // 'duration' => $this->duration,
            // 'amount' => $this->amount,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like','version.duration',$this->duration])
            ->andFilterWhere(['like','version.amount',$this->amount])
            ->andFilterWhere(['like','currency.name',$this->currency_id])
            ->andFilterWhere(['like', 'reference', $this->reference])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'pdf_file', $this->pdf_file])
            ->andFilterWhere(['like', 'version.status', $this->status])
            ->andFilterWhere(['like', 'created_by', $this->created_by])
            ->andFilterWhere(['like', 'updated_by', $this->updated_by]);

        return $dataProvider;
    }



}
