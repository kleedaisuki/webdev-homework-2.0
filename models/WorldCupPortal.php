<?php
/**
 * 用途：复用已发布赛事、球队、球场与精选集锦，提供赛事总览及世界杯专题的只读聚合数据。
 * 作者：zhixiu-feng；星河工坊重构扩展
 */

namespace app\models;

use yii\db\ActiveQuery;

class WorldCupPortal
{
    public static function tournament(): ?Tournament
    {
        return Tournament::findOne(['edition' => Tournament::DEFAULT_EDITION]);
    }

    public static function matches(): ActiveQuery
    {
        return Fixture::findPublished()->alias('f')
            ->innerJoin(['t' => Tournament::tableName()], 't.id = f.tournament_id')
            ->andWhere(['t.edition' => Tournament::DEFAULT_EDITION])
            ->with(['homeTeam', 'awayTeam', 'venue']);
    }

    public static function officialMatches(): ActiveQuery
    {
        return self::matches()->andWhere(['f.is_demo' => 0]);
    }

    public static function recentResults(int $limit = 6): array
    {
        return self::matches()
            ->andWhere(['f.match_status' => Fixture::STATUS_FINISHED])
            ->orderBy(['f.score_updated_at' => SORT_DESC, 'f.id' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    /**
     * 首页赛事总览核心 KPI（全部由官方已发布赛事实库聚合）。
     */
    public static function overviewStats(): array
    {
        $official = self::officialMatches()->all();
        $totalGoals = 0;
        $finishedCount = 0;
        $penaltiesCount = 0;
        $extraTimeCount = 0;
        $teamIds = [];
        $venueIds = [];

        foreach ($official as $fixture) {
            $teamIds[$fixture->home_team_id] = true;
            $teamIds[$fixture->away_team_id] = true;
            $venueIds[$fixture->venue_id] = true;
            if ($fixture->isFinished()) {
                $finishedCount++;
                $totalGoals += (int) $fixture->home_score + (int) $fixture->away_score;
            }
            if ($fixture->decided_by === 'penalties') {
                $penaltiesCount++;
            } elseif ($fixture->decided_by === 'extra-time') {
                $extraTimeCount++;
            }
        }

        return [
            'teamsCount' => count($teamIds),
            'matchesCount' => count($official),
            'venuesCount' => count($venueIds),
            'totalGoals' => $totalGoals,
            'avgGoals' => $finishedCount > 0 ? round($totalGoals / $finishedCount, 2) : 0.0,
            'penaltiesCount' => $penaltiesCount,
            'extraTimeCount' => $extraTimeCount,
        ];
    }

    /**
     * 读取决赛与季军赛，生成冠亚季军荣耀卡数据。
     */
    public static function podium(): array
    {
        $final = self::officialMatches()->andWhere(['f.stage' => 'final'])->one();
        $thirdPlace = self::officialMatches()->andWhere(['f.stage' => 'third-place'])->one();

        $champion = null;
        $runnerUp = null;
        if ($final !== null && $final->isFinished()) {
            $homeWins = $final->winner_side === 'home'
                || ($final->winner_side === null && (int) $final->home_score > (int) $final->away_score);
            $champion = $homeWins ? $final->homeTeam : $final->awayTeam;
            $runnerUp = $homeWins ? $final->awayTeam : $final->homeTeam;
        }

        $third = null;
        if ($thirdPlace !== null && $thirdPlace->isFinished()) {
            $homeWins = $thirdPlace->winner_side === 'home'
                || ($thirdPlace->winner_side === null && (int) $thirdPlace->home_score > (int) $thirdPlace->away_score);
            $third = $homeWins ? $thirdPlace->homeTeam : $thirdPlace->awayTeam;
        }

        return [
            'final' => $final,
            'thirdPlace' => $thirdPlace,
            'champion' => $champion,
            'runnerUp' => $runnerUp,
            'third' => $third,
        ];
    }

    /**
     * 首页展示的美加墨代表性球场（覆盖三国，含办赛数与总进球）。
     */
    public static function featuredVenues(int $limit = 6): array
    {
        $counts = [];
        $goals = [];
        foreach (self::officialMatches()->all() as $fixture) {
            $vid = $fixture->venue_id;
            $counts[$vid] = ($counts[$vid] ?? 0) + 1;
            if ($fixture->isFinished()) {
                $goals[$vid] = ($goals[$vid] ?? 0) + (int) $fixture->home_score + (int) $fixture->away_score;
            }
        }

        $preferred = [
            'New York/New Jersey Stadium',
            'Mexico City Stadium',
            'Los Angeles Stadium',
            'Dallas Stadium',
            'BC Place Vancouver',
            'Monterrey Stadium',
        ];

        $allVenues = Venue::find()->andWhere(['not', ['image_path' => null]])->all();
        usort($allVenues, static function (Venue $a, Venue $b) use ($preferred, $counts) {
            $pa = array_search($a->name, $preferred, true);
            $pb = array_search($b->name, $preferred, true);
            $ra = $pa === false ? 99 : $pa;
            $rb = $pb === false ? 99 : $pb;
            if ($ra !== $rb) {
                return $ra <=> $rb;
            }
            return ($counts[$b->id] ?? 0) <=> ($counts[$a->id] ?? 0);
        });

        $result = [];
        foreach (array_slice($allVenues, 0, $limit) as $venue) {
            $result[] = [
                'venue' => $venue,
                'matchesCount' => $counts[$venue->id] ?? 0,
                'goalsCount' => $goals[$venue->id] ?? 0,
            ];
        }
        return $result;
    }

    /**
     * 首页数据预览：官方赛程球队进攻榜 Top N。
     */
    public static function topScoringTeams(int $limit = 6): array
    {
        $stats = [];
        foreach (self::officialMatches()->andWhere(['f.match_status' => Fixture::STATUS_FINISHED])->all() as $fixture) {
            foreach ([
                [$fixture->homeTeam, (int) $fixture->home_score, (int) $fixture->away_score],
                [$fixture->awayTeam, (int) $fixture->away_score, (int) $fixture->home_score],
            ] as [$team, $gf, $ga]) {
                if (!isset($stats[$team->id])) {
                    $stats[$team->id] = [
                        'team' => $team,
                        'played' => 0,
                        'wins' => 0,
                        'goalsFor' => 0,
                        'goalsAgainst' => 0,
                    ];
                }
                $stats[$team->id]['played']++;
                $stats[$team->id]['goalsFor'] += $gf;
                $stats[$team->id]['goalsAgainst'] += $ga;
                if ($gf > $ga) {
                    $stats[$team->id]['wins']++;
                }
            }
        }

        usort($stats, static function (array $a, array $b) {
            return [$b['goalsFor'], $b['goalsFor'] - $b['goalsAgainst'], $b['wins']]
                <=> [$a['goalsFor'], $a['goalsFor'] - $a['goalsAgainst'], $a['wins']];
        });

        return array_slice($stats, 0, $limit);
    }

    /**
     * 首页大洲参赛与进球分布（数据看板预览）。
     */
    public static function confederationBreakdown(): array
    {
        $teams = NationalTeam::find()->andWhere(['not', ['confederation' => null]])->all();
        $counts = [];
        foreach ($teams as $team) {
            $key = $team->confederation;
            if (!isset($counts[$key])) {
                $counts[$key] = [
                    'code' => $key,
                    'label' => $team->confederationLabel(),
                    'teams' => 0,
                ];
            }
            $counts[$key]['teams']++;
        }
        usort($counts, static fn ($a, $b) => $b['teams'] <=> $a['teams']);
        return $counts;
    }

    /**
     * 首页推荐精选集锦（优先读取数据库 highlight 表）。
     */
    public static function featuredHighlights(int $limit = 4): array
    {
        return Highlight::findPublished()
            ->andWhere(['is_featured' => 1])
            ->with(['fixture.homeTeam', 'fixture.awayTeam', 'fixture.venue'])
            ->limit($limit)
            ->all();
    }

    /**
     * 兼容旧版 WorldCupHubController 调用。
     */
    public static function highlights(): array
    {
        $rows = Highlight::findPublished()
            ->with(['fixture.homeTeam', 'fixture.awayTeam', 'fixture.venue'])
            ->all();
        if ($rows !== []) {
            $themes = ['orange', 'green', 'blue', 'cream'];
            $result = [];
            foreach ($rows as $index => $item) {
                $fixture = $item->fixture;
                $codes = $fixture !== null
                    ? [$fixture->homeTeam->code, $fixture->awayTeam->code]
                    : ['20', '26'];
                $result[] = [
                    'title' => $item->title,
                    'label' => $item->tag,
                    'summary' => $item->summary,
                    'codes' => $codes,
                    'theme' => $themes[$index % count($themes)],
                    'url' => $item->video_url,
                    'cover' => $item->resolvedCoverImage(),
                ];
            }
            return $result;
        }

        return [
            ['title' => '韩国 × 捷克', 'label' => '小组赛 · A 组', 'codes' => ['KOR', 'CZE'], 'theme' => 'orange',
                'url' => 'https://www.fifa.com/en/watch/1iidGe97khg8lmdSRopdh4'],
            ['title' => '美国 × 巴拉圭', 'label' => '小组赛 · D 组', 'codes' => ['USA', 'PAR'], 'theme' => 'green',
                'url' => 'https://www.fifa.com/en/watch/6jzgitUqP6YyXpwwuY6VRc'],
            ['title' => '更多世界杯影像', 'label' => 'FIFA 官方视频', 'codes' => ['20', '26'], 'theme' => 'cream',
                'url' => 'https://www.fifa.com/en/watch'],
        ];
    }

    public static function discussion(int $limit = 6): array
    {
        return [
            'messages' => GuestMessage::findApproved()->select(['nickname', 'body', 'created_at'])
                ->orderBy(['created_at' => SORT_DESC, 'id' => SORT_DESC])->limit($limit)->asArray()->all(),
            'canSubmit' => true,
        ];
    }
}
