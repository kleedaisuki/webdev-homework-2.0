<?php
/**
 * 用途：补充世界杯届次、国家队、球场与课设成员的展示属性字段。
 * 作者：星河工坊
 */

use yii\db\Migration;

class m261128_000001_enrich_world_cup_entities extends Migration
{
    public function safeUp()
    {
        $this->addColumn('{{%tournament}}', 'start_date', $this->date()->null()->comment('开赛日期'));
        $this->addColumn('{{%tournament}}', 'end_date', $this->date()->null()->comment('决赛日期'));
        $this->addColumn('{{%tournament}}', 'hosts', $this->string(120)->null()->comment('主办国展示文本'));

        $this->addColumn('{{%national_team}}', 'name_zh', $this->string(100)->null()->comment('中文队名'));
        $this->addColumn('{{%national_team}}', 'confederation', $this->string(16)->null()->comment('所属足联'));
        $this->addColumn('{{%national_team}}', 'flag_code', $this->string(12)->null()->comment('旗帜文件代码'));
        $this->addColumn('{{%national_team}}', 'is_host', $this->smallInteger(1)->unsigned()->notNull()->defaultValue(0)->comment('是否东道主'));
        $this->addColumn('{{%national_team}}', 'titles_count', $this->smallInteger()->unsigned()->notNull()->defaultValue(0)->comment('世界杯夺冠次数'));
        $this->addColumn('{{%national_team}}', 'is_debut', $this->smallInteger(1)->unsigned()->notNull()->defaultValue(0)->comment('是否2026队史首秀'));
        $this->addColumn('{{%national_team}}', 'summary', $this->string(300)->notNull()->defaultValue('')->comment('球队简介'));
        $this->createIndex('idx_national_team_confederation', '{{%national_team}}', 'confederation');

        $this->addColumn('{{%venue}}', 'name_zh', $this->string(150)->null()->comment('中文球场名'));
        $this->addColumn('{{%venue}}', 'city_zh', $this->string(100)->null()->comment('中文城市名'));
        $this->addColumn('{{%venue}}', 'country', $this->string(16)->null()->comment('所属国家代码：USA/MEX/CAN'));
        $this->addColumn('{{%venue}}', 'capacity', $this->integer()->unsigned()->null()->comment('观众容量'));
        $this->addColumn('{{%venue}}', 'summary', $this->string(300)->notNull()->defaultValue('')->comment('球场简介'));
        $this->addColumn('{{%venue}}', 'image_path', $this->string(255)->null()->comment('本地球场实景路径'));
        $this->addColumn('{{%venue}}', 'image_credit', $this->string(255)->null()->comment('图片来源署名'));
        $this->createIndex('idx_venue_country', '{{%venue}}', 'country');

        $this->addColumn('{{%project_member}}', 'avatar_path', $this->string(255)->null()->comment('成员头像本地路径'));
    }

    public function safeDown()
    {
        $this->dropColumn('{{%project_member}}', 'avatar_path');

        $this->dropIndex('idx_venue_country', '{{%venue}}');
        foreach (['image_credit', 'image_path', 'summary', 'capacity', 'country', 'city_zh', 'name_zh'] as $column) {
            $this->dropColumn('{{%venue}}', $column);
        }

        $this->dropIndex('idx_national_team_confederation', '{{%national_team}}');
        foreach (['summary', 'is_debut', 'titles_count', 'is_host', 'flag_code', 'confederation', 'name_zh'] as $column) {
            $this->dropColumn('{{%national_team}}', $column);
        }

        foreach (['hosts', 'end_date', 'start_date'] as $column) {
            $this->dropColumn('{{%tournament}}', $column);
        }
    }
}
