<?php

namespace app\models;

use app\enums\ContentStatus;
use app\enums\QuotationStatus;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;
use yii\db\Query;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "quotation".
 *
 * @property int $id
 * @property int $customer_id
 * @property int $quotation_type_id
 * @property int|null $curn_reference
 * @property int|null $status
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property Customer $customer
 * @property QuotationType $quotationType
 */
class Quotation extends \yii\db\ActiveRecord
{
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
                'value' => new Expression('NOW()'),
            ],
        ];
    }
    public static function tableName()
    {
        return 'quotation';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['customer_id', 'quotation_type_id', 'status'], 'required'],
            [['curn_reference'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'customer_id' => 'Customer Name',
            'quotation_type_id' => 'Quotation Type',
            'curn_reference' => 'Reference',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Gets query for [[Customer]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCustomer()
    {
        return $this->hasOne(Customer::class, ['id' => 'customer_id']);
    }

    /**
     * Gets query for [[QuotationType]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQuotationType()
    {
        return $this->hasOne(QuotationType::class, ['id' => 'quotation_type_id']);
    }
    public function getVersions()
    {
        return $this->hasMany(Version::class, ['quotation_id' => 'id']);
    }
    public function getLatestVersion()
    {

        return $this->hasOne(Version::className(), ['quotation_id' => 'id'])->orderBy(['id' => SORT_DESC])->one();
    }
    public function getProjects()
    {
        return $this->hasMany(Project::class, ['quotation_id' => 'id']);
    }

    public function generateReference()
    {
        return $this->id . '-' . $this->customer->code . '-' . $this->quotationType->code . '-' . date('my');
    }

    public function getVersionPhase($Quotation)
    {

        $query = (new Query())
            ->select([
                'P.name',
                'VP.duration',
                'CAST(VP.created_at AS DATE) AS created_at',
                'VP.status'
            ])
            ->from(['P' => 'phase'])
            ->innerJoin(['VP' => 'version_phase'], 'P.id = VP.phase_id')
            ->innerJoin(['V' => 'version'], 'V.id = VP.version_id')
            ->where([
                'V.status' => ['in', 'accepted', 'pending'],
                'V.quotation_id' => $Quotation,
                'VP.status' => 'active'
            ])
            ->all();
        return $query;
    }

    // Quotation Filtering
    public static function getQuotationListByCustomer($customer_id)
    {
        $quotations = self::find()
            ->leftJoin('project', 'project.quotation_id = quotation.id')
            ->where(['quotation.customer_id' => $customer_id, 'quotation.status' => [QuotationStatus::PENDING, QuotationStatus::SENT]])
            ->andWhere(['not', ['curn_reference' => null]])
            ->andWhere(['project.id' => null])
            ->select(['quotation.id', 'quotation.curn_reference AS name'])
            ->asArray()
            ->all();
        return $quotations;
    }


    //just for set the data while update (form array helper)
    public static function getQuotationProject($customer_id)
    {

        if (yii::$app->request->get('customer') && yii::$app->request->get('id')) {
            return self::find()
                ->where(['customer_id' => $customer_id, 'quotation.status' => 'accepted'])
                ->select(['curn_reference', 'id'])->indexBy('id')->column();
        } elseif (yii::$app->request->get('customer')) {
            return self::find()->where(['customer_id' => $customer_id, 'quotation.status' => ['pending', 'sent']])
                ->andWhere(['not', ['curn_reference' => null]])
                ->select(['curn_reference', 'id'])->indexBy('id')->column();
        } elseif (yii::$app->request->get('id')) {
            return self::find()->where(['customer_id' => $customer_id, 'quotation.status' => 'accepted'])->select(['curn_reference', 'id'])->indexBy('id')->column();
        }
    }
    //phase project filtering
    public static function getQuotationPhaseList($customer_id, $quotation_id)
    {
        $phases = self::find()
            ->innerJoin('version', 'version.quotation_id = quotation.id')
            ->innerJoin('version_phase', 'version_phase.version_id = version.id')
            ->innerJoin('phase', 'phase.id = version_phase.phase_id')
            ->where(['quotation.id' => $quotation_id, 'quotation.customer_id' => $customer_id, 'quotation.status' => 'pending', 'version_phase.status' => 'active'])
            ->select(['phase.name AS id', 'phase.name'])
            ->asArray()
            ->all();

        return $phases;
    }
    // for update project phase
    public static function getPhaseQuotation($customer_id, $quotation_id)
    {
        $phases = self::find()
            ->innerJoin('version', 'version.quotation_id = quotation.id')
            ->innerJoin('version_phase', 'version_phase.version_id = version.id')
            ->innerJoin('phase', 'phase.id = version_phase.phase_id')
            ->where(['quotation.id' => $quotation_id, 'quotation.customer_id' => $customer_id, 'quotation.status' => 'accepted', 'version_phase.status' => 'active'])
            ->select(['phase.name AS id', 'phase.name'])
            ->asArray()
            ->all();

        $formattedData = ArrayHelper::map($phases, 'id', 'name');
        return $formattedData;
    }
}
