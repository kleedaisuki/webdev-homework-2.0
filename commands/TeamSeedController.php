<?php
/**
 * 用途：事务初始化星河工坊课设团队资料，支持全新初始化与从占位名平滑对齐真实成员。
 * 作者：zhixiu-feng；星河工坊信息对齐
 */

namespace app\commands;

use app\models\MemberLink;
use app\models\ProjectMember;
use app\models\ProjectTeam;
use Yii;
use yii\console\Controller;
use yii\db\ActiveRecord;
use yii\helpers\Console;

class TeamSeedController extends Controller
{
    private const TEAM_NAME = '星河工坊';
    private const TEAM_SUMMARY = '南开大学《互联网数据库开发》课程设计团队。四位成员协作构建 2026 美加墨世界杯专题站，打通数据建模、赛事可视化、前台展示与后台审核发布全链路。';

    /** php yii team-seed；不覆盖后续后台编辑的资料。 */
    public function actionIndex(): int
    {
        if (ProjectTeam::findPublic()->exists()) {
            $this->stdout("团队已存在，保留全部资料。\n");
            return 0;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $team = new ProjectTeam([
                'slug' => ProjectTeam::PUBLIC_SLUG,
                'name' => self::TEAM_NAME,
                'summary' => self::TEAM_SUMMARY,
            ]);
            $this->saveRecord($team);

            $this->fillMembers($team);
            $transaction->commit();
            $this->stdout("已创建星河工坊团队、4 位真实成员资料与项目链接。\n");
            return 0;
        } catch (\Throwable $error) {
            $transaction->rollBack();
            $this->stderr("初始化失败，未保存部分资料：" . $error->getMessage() . "\n", Console::FG_RED);
            return 1;
        }
    }

    /** 将现有占位团队平滑对齐到星河工坊与四位真实成员及头像。 */
    public function actionSyncRoster(): int
    {
        $team = ProjectTeam::findPublic()->with('members')->one();
        if ($team === null) {
            return $this->actionIndex();
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $team->name = self::TEAM_NAME;
            $team->summary = self::TEAM_SUMMARY;
            $this->saveRecord($team);

            $this->fillMembers($team, true);
            $transaction->commit();
            $this->stdout("已将团队与四位成员资料对齐为星河工坊（含头像路径）。\n");
            return 0;
        } catch (\Throwable $error) {
            $transaction->rollBack();
            $this->stderr("同步失败，已回滚：" . $error->getMessage() . "\n", Console::FG_RED);
            return 1;
        }
    }

    /** 兼容原有命令：显式升级原始两人演示种子。 */
    public function actionCompleteDemo(): int
    {
        return $this->actionSyncRoster();
    }

    private function fillMembers(ProjectTeam $team, bool $overwrite = false): void
    {
        foreach (require dirname(__DIR__) . '/config/portfolio.php' as $key => $profile) {
            $member = ProjectMember::findOne(['project_team_id' => $team->id, 'contribution_key' => $key]);
            if ($member === null) {
                $member = new ProjectMember([
                    'project_team_id' => $team->id,
                    'contribution_key' => $key,
                    'display_name' => $profile['name'],
                    'role' => $profile['role'],
                    'bio' => $profile['summary'],
                    'avatar_path' => $profile['avatar'],
                    'sort_order' => (int) $profile['number'] * 10,
                ]);
                $this->saveRecord($member);
            } elseif ($overwrite) {
                $member->display_name = $profile['name'];
                $member->role = $profile['role'];
                $member->bio = $profile['summary'];
                $member->avatar_path = $profile['avatar'];
                $member->sort_order = (int) $profile['number'] * 10;
                $this->saveRecord($member);
            } elseif ($member->avatar_path === null || $member->avatar_path === '') {
                $member->avatar_path = $profile['avatar'];
                $this->saveRecord($member);
            }

            if ($key === 'member-2' && !$member->getLinks()->exists()) {
                $this->saveRecord(new MemberLink([
                    'project_member_id' => $member->id,
                    'title' => '项目仓库',
                    'url' => 'https://github.com/kleedaisuki/webdev-homework-2.0',
                    'sort_order' => 0,
                ]));
            }
        }
    }

    private function saveRecord(ActiveRecord $record): void
    {
        if (!$record->save()) {
            throw new \RuntimeException(implode('；', $record->getFirstErrors()));
        }
    }
}
