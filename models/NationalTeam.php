<?php
/**
 * 用途：国家队模型 NationalTeam（W07 比赛与赛果浏览）。
 * 作者：孙锘梵（2410868，成员3）
 */

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * 参赛国家队。code 为三位大写 ASCII 代码，演示队使用保留的本地代码 DMA/DMB。
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string|null $name_zh
 * @property string|null $confederation
 * @property string|null $flag_code
 * @property int $is_host
 * @property int $titles_count
 * @property int $is_debut
 * @property string $summary
 * @property string $created_at
 * @property string $updated_at
 */
class NationalTeam extends ActiveRecord
{
    public const CONFEDERATIONS = [
        'UEFA' => '欧足联',
        'CONMEBOL' => '南美足联',
        'AFC' => '亚足联',
        'CAF' => '非洲足联',
        'CONCACAF' => '中北美及加勒比足联',
        'OFC' => '大洋洲足联',
    ];

    public static function tableName()
    {
        return '{{%national_team}}';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'value' => static function () {
                    return gmdate('Y-m-d H:i:s');
                },
            ],
        ];
    }

    public function rules()
    {
        return [
            [['code', 'name'], 'required'],
            [['code'], 'trim'],
            [['code'], 'string', 'length' => 3],
            [['code'], 'match', 'pattern' => '/^[A-Z0-9]{3}$/', 'message' => '代码必须是 3 位大写 ASCII 字母或数字。'],
            [['code'], 'unique'],
            [['name', 'name_zh', 'confederation', 'flag_code', 'summary'], 'trim'],
            [['name', 'name_zh'], 'string', 'max' => 100],
            [['confederation'], 'string', 'max' => 16],
            [['flag_code'], 'string', 'max' => 12],
            [['summary'], 'default', 'value' => ''],
            [['summary'], 'string', 'max' => 300],
            [['is_host', 'is_debut'], 'default', 'value' => 0],
            [['is_host', 'is_debut'], 'integer', 'min' => 0, 'max' => 1],
            [['titles_count'], 'default', 'value' => 0],
            [['titles_count'], 'integer', 'min' => 0, 'max' => 20],
        ];
    }

    public function displayName(): string
    {
        return ($this->name_zh !== null && $this->name_zh !== '') ? $this->name_zh : $this->name;
    }

    public function flagUrl(): ?string
    {
        $key = ($this->flag_code !== null && $this->flag_code !== '') ? strtolower($this->flag_code) : strtolower($this->code);
        $relative = '/images/flags/' . $key . '.svg';
        return is_file(\Yii::getAlias('@webroot') . $relative) ? $relative : null;
    }

    public function confederationLabel(): string
    {
        return self::CONFEDERATIONS[$this->confederation] ?? ($this->confederation ?: '—');
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'code' => '代码',
            'name' => '名称',
            'created_at' => '创建时间',
            'updated_at' => '更新时间',
        ];
    }

    /**
     * 该队作为主队的比赛。
     */
    public function getHomeFixtures(): ActiveQuery
    {
        return $this->hasMany(Fixture::class, ['home_team_id' => 'id']);
    }

    /**
     * 该队作为客队的比赛。
     */
    public function getAwayFixtures(): ActiveQuery
    {
        return $this->hasMany(Fixture::class, ['away_team_id' => 'id']);
    }
}
