<?php
/**
 * 用途：创建精选集锦与焦点战报表 highlight，关联到具体比赛并支持前后台展示管理。
 * 作者：星河工坊
 */

use yii\db\Migration;

class m261128_000002_create_highlight_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%highlight}}', [
            'id' => $this->primaryKey()->unsigned(),
            'highlight_key' => $this->string(80)->notNull()->comment('稳定导入标识'),
            'fixture_id' => $this->integer()->unsigned()->null()->comment('FK -> fixture.id，可空'),
            'title' => $this->string(160)->notNull()->comment('战报或集锦标题'),
            'tag' => $this->string(40)->notNull()->comment('看点标签'),
            'summary' => $this->string(500)->notNull()->defaultValue('')->comment('赛况提要'),
            'video_url' => $this->string(2048)->notNull()->comment('FIFA 官方视频或战报链接'),
            'cover_image' => $this->string(255)->null()->comment('本地封面图路径，为空时回落到球场实景'),
            'is_featured' => $this->smallInteger(1)->unsigned()->notNull()->defaultValue(0)->comment('是否首页推荐'),
            'sort_order' => $this->integer()->unsigned()->notNull()->defaultValue(0)->comment('排序权重'),
            'publication_status' => $this->string(16)->notNull()->defaultValue('published')->comment('draft / published'),
            'created_at' => $this->dateTime()->notNull()->comment('UTC'),
            'updated_at' => $this->dateTime()->notNull()->comment('UTC'),
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->createIndex('uq_highlight_key', '{{%highlight}}', 'highlight_key', true);
        $this->createIndex('idx_highlight_fixture', '{{%highlight}}', 'fixture_id');
        $this->createIndex('idx_highlight_public', '{{%highlight}}', ['publication_status', 'is_featured', 'sort_order', 'id']);

        $this->addForeignKey(
            'fk_highlight_fixture',
            '{{%highlight}}',
            'fixture_id',
            '{{%fixture}}',
            'id',
            'SET NULL',
            'RESTRICT'
        );

        $this->execute("ALTER TABLE {{%highlight}} ADD CONSTRAINT chk_highlight_status CHECK (publication_status IN ('draft','published'))");
        $this->execute("ALTER TABLE {{%highlight}} ADD CONSTRAINT chk_highlight_featured CHECK (is_featured IN (0,1))");
    }

    public function safeDown()
    {
        $this->dropTable('{{%highlight}}');
    }
}
