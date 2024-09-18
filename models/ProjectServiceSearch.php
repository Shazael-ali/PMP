<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\ProjectService;

/**
 * ProjectServiceSearch represents the model behind the search form of `app\models\ProjectService`.
 */
class ProjectServiceSearch extends ProjectService
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['duration', 'status', 'created_by', 'updated_by', 'project_id','service_id','price','currency_id'], 'safe'],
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
    public function search($params,$project)
    {
        $query = ProjectService::find()->where(['project_id'=>$project]);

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
          $query->joinWith('service');
          $query->joinWith('project');
          $query->joinWith('currency');

        $query
            ->andFilterWhere(['project_service.id' => $this->id])
            ->andFilterWhere(['like','project.name',$this->project_id])
            ->andFilterWhere(['like','service.name',$this->service_id])
            ->andFilterWhere(['like','price',$this->price])
            ->andFilterWhere(['like', 'duration', $this->duration])
            ->andFilterWhere(['like', 'project_service.status', $this->status])
            ->andFilterWhere(['like','currency.name',$this->currency_id])
            ->andFilterWhere(['like', 'created_by', $this->created_by])
            ->andFilterWhere(['like', 'updated_by', $this->updated_by]);

        return $dataProvider;
    }
}
