<?php
/**
 * 用途：精选集锦与焦点战报模型 Highlight，关联具体比赛并支持首页/详情/看板多处展示。
 * 作者：星河工坊
 */

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $highlight_key
 * @property int|null $fixture_id
 * @property string $title
 * @property string $tag
 * @property string $summary
 * @property string $video_url
 * @property string|null $cover_image
 * @property int $is_featured
 * @property int $sort_order
 * @property string $publication_status
 * @property string $created_at
 * @property string $updated_at
 * @property Fixture|null $fixture
 */
class Highlight extends ActiveRecord
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    public static function tableName()
    {
        return '{{%highlight}}';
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
            [['highlight_key', 'title', 'tag', 'video_url'], 'required'],
            [['highlight_key', 'title', 'tag', 'summary', 'video_url', 'cover_image'], 'trim'],
            [['summary'], 'default', 'value' => ''],
            [['is_featured', 'sort_order'], 'default', 'value' => 0],
            [['publication_status'], 'default', 'value' => self::STATUS_PUBLISHED],
            [['highlight_key'], 'string', 'max' => 80],
            [['highlight_key'], 'unique'],
            [['title'], 'string', 'max' => 160],
            [['tag'], 'string', 'max' => 40],
            [['summary'], 'string', 'max' => 500],
            [['video_url'], 'string', 'max' => 2048],
            [['video_url'], 'url'],
            [['cover_image'], 'string', 'max' => 255],
            [['fixture_id', 'sort_order'], 'integer', 'min' => 0],
            [['is_featured'], 'integer', 'min' => 0, 'max' => 1],
            [['publication_status'], 'in', 'range' => [self::STATUS_DRAFT, self::STATUS_PUBLISHED]],
            [['fixture_id'], 'exist', 'skipOnEmpty' => true, 'targetClass' => Fixture::class, 'targetAttribute' => 'id'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'highlight_key' => '集锦标识',
            'fixture_id' => '关联比赛',
            'title' => '标题',
            'tag' => '看点标签',
            'summary' => '赛况提要',
            'video_url' => '官方观看地址',
            'cover_image' => '封面图',
            'is_featured' => '首页推荐',
            'sort_order' => '排序',
            'publication_status' => '发布状态',
        ];
    }

    public static function findPublished(): ActiveQuery
    {
        return static::find()
            ->andWhere(['publication_status' => self::STATUS_PUBLISHED])
            ->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_ASC]);
    }

    public function getFixture(): ActiveQuery
    {
        return $this->hasOne(Fixture::class, ['id' => 'fixture_id']);
    }

    public function resolvedCoverImage(): ?string
    {
        if ($this->cover_image !== null && $this->cover_image !== '') {
            return $this->cover_image;
        }
        if ($this->fixture !== null && $this->fixture->venue !== null && $this->fixture->venue->image_path) {
            return $this->fixture->venue->image_path;
        }
        return null;
    }
}
