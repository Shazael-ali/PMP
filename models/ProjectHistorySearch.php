<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\ProjectHistory;
use Yii;

/**
 * ProjectHistorySearch represents the model behind the search form of `app\models\ProjectHistory`.
 */
class ProjectHistorySearch extends ProjectHistory
{
    /**
     * {@inheritdoc}
     */
     public $reference;
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['phase', 'status', 'created_by','project_id','created_at','reference'], 'safe'],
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
    public function search($params)
    {
            // $customer = Yii::$app->request->get('customer'); // $customer = Yii::$app->request->get('customer');
            $project = Yii::$app->request->get('project');
        $query = ProjectHistory::find()->where(['project_id'=> $project]);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
              'pagination' => [
              'pageSize' => 20,
              ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        $query->joinWith('project');
        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,


        ]);

        $query->andFilterWhere(['like', 'phase', $this->phase])
            ->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'project.name', $this->project_id])
            ->andFilterWhere(['like', 'created_by', $this->created_by])
            ->andFilterWhere(['like','project_history.created_at',$this->created_at]);


        return $dataProvider;
    }

    public function searchByOneProject($params, $projectId)
    {
    $query = ProjectHistory::find()->where(['project_id' => $projectId]);

    $dataProvider = new ActiveDataProvider([
    'query' => $query,
    'pagination' => [
    'pageSize' => 20,
    ],
    ]);

    $this->load($params);

    if (!$this->validate()) {
    // Uncomment the following line if you do not want to return any records when validation fails
    // $query->where('0=1');
    return $dataProvider;
    }

   // $query->joinWith('project');
    $query->joinWith(['project', 'project.quotation']);

    $query->andFilterWhere(['like', 'project_history.id', $this->id])
    ->andFilterWhere(['like', 'phase', $this->phase])
    ->andFilterWhere(['like', 'status', $this->status])
    ->andFilterWhere(['like', 'project.name', $this->project_id])
    ->andFilterWhere(['like', 'created_by', $this->created_by])
    ->andFilterWhere(['like', 'quotation.reference', $this->reference])
    ->andFilterWhere(['like','project_history.created_at',$this->created_at]);


    return $dataProvider;
    }
}
