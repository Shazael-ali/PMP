<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\VersionPhase;
use yii\db\Expression;

/**
 * VersionPhaseSearch represents the model behind the search form of `app\models\VersionPhase`.
 */
class VersionPhaseSearch extends VersionPhase
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id' ,'duration'], 'integer'],
            [['version_id', 'phase_id', 'created_at', 'updated_at','status', 'created_by', 'updated_by'], 'safe'],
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
    public function search($params,$version)
    {
        $query = VersionPhase::find()->where(['version_id'=>$version]);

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
        $query->joinWith('phase');
        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'version_id' => $this->version_id,
           // 'phase_id' => $this->phase_id,
           // 'duration' => $this->duration,
            // 'created_at' => $this->created_at,
            // 'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like','phase.name',$this->phase_id])
            ->andFilterWhere(['like','version_phase.duration',$this->duration])
            ->andFilterWhere(['like', 'version_phase.status', $this->status])
            ->andFilterWhere(['like','version_phase.created_at',$this->created_at])
            ->andFilterWhere(['like', 'created_by', $this->created_by])
            ->andFilterWhere(['like', 'updated_by', $this->updated_by]);

        return $dataProvider;
    }
    // public function searchbyQuotation($params,$Quotation){
    //  $query = Phase::find()
    //  ->alias('P')
    //  ->select([
    //  'P.name',
    //  'VP.duration',
    //  new Expression('CAST(VP.created_at AS DATE) AS created_at'),
    //  'VP.status'
    //  ])
    //  ->innerJoin(['VP' => 'version_phase'], 'P.id = VP.phase_id')
    //  ->innerJoin(['V' => 'version'], 'V.id = VP.version_id')
    //  ->where([
    //  'V.status' => ['accepted', 'pending'],
    //  'V.quotation_id' => $Quotation,
    //  'VP.status' => 'active'
    //  ])
    //  ->asArray()
    //  ->all();


    //   $dataProvider = new ActiveDataProvider([
    //   'query' => $query,
    //   ]);

    //   $this->load($params);

    //   if (!$this->validate()) {
    //   // uncomment the following line if you do not want to return any records when validation fails
    //   // $query->where('0=1');
    //   return $dataProvider;
    //   }

    //     $query->andFilterWhere(['like','phase.name',$this->phase_id])
    //     ->andFilterWhere(['like','version_phase.duration',$this->duration])
    //     ->andFilterWhere(['like', 'version_phase.status', $this->status])
    //     ->andFilterWhere(['like','version_phase.created_at',$this->created_at])
    //     ->andFilterWhere(['like', 'created_by', $this->created_by])
    //     ->andFilterWhere(['like', 'updated_by', $this->updated_by]);

    //     return $dataProvider;
    // }

    // public function searchbyQuotation($params, $Quotation)
    // {

    // $query=VersionPhase::find()
    // // ->select('phase.name','version_phase.duration','version_phase.created_at','version_phase.status')
    // ->innerJoin('phase','phase.id = version_phase.phase_id')
    // ->innerJoin('version','version.id=version_phase.version_id')
    // ->where(['version.status' => ['accepted', 'pending'],'version.quotation_id'=>$Quotation,'version_phase.status'=>'active']);

    // $dataProvider = new ActiveDataProvider([
    // 'query' => $query,
    // ]);

    // // Load the parameters
    // if (!$this->load($params) || !$this->validate()) {
    // return $dataProvider; // Return data provider without filtering if validation fails
    // }

    // // Apply additional filtering
    // $query->andFilterWhere(['like', 'phase.name', $this->phase_id])
    // ->andFilterWhere(['like', 'version_phase.duration', $this->duration])
    // ->andFilterWhere(['like', 'version_phase.status', $this->status])
    // ->andFilterWhere(['like', 'version_phase.created_at', $this->created_at])
    // ->andFilterWhere(['like', 'version_phase.created_by', $this->created_by])
    // ->andFilterWhere(['like', 'version_phase.updated_by', $this->updated_by]);

    // return $dataProvider;
    // }

    public function searchbyQuotation($params, $Quotation)
    {
    $query = VersionPhase::find()
    ->joinWith(['phase', 'version']) // Using joinWith to join the related tables
    ->where([
    'version.status' => ['accepted', 'pending'],
    'version.quotation_id' => $Quotation,
    'version_phase.status' => 'active'
    ]);

    $dataProvider = new ActiveDataProvider([
    'query' => $query,
    ]);

    if (!$this->load($params) || !$this->validate()) {
    // Return data provider without filtering if validation fails
    return $dataProvider;
    }

    // Apply additional filtering conditions
    $query->andFilterWhere(['like', 'phase.name', $this->phase_id])
    ->andFilterWhere(['like', 'version_phase.duration', $this->duration])
    ->andFilterWhere(['like', 'version_phase.status', $this->status])
    ->andFilterWhere(['like', 'version_phase.created_at', $this->created_at])
    ->andFilterWhere(['like', 'version_phase.created_by', $this->created_by])
    ->andFilterWhere(['like', 'version_phase.updated_by', $this->updated_by]);

    return $dataProvider;
    }


}
