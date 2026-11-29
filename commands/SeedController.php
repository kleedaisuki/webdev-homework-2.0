<?php
/**
 * 用途：从 data/seed/world-cup-sample.csv 导入世界杯样本数据（W07）。
 * 作者：孙锘梵（2410868，成员3）
 */

namespace app\commands;

use app\models\Fixture;
use app\models\Highlight;
use app\models\NationalTeam;
use app\models\Tournament;
use app\models\Venue;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

/**
 * 样本导入命令：`php yii seed/fixtures`
 *
 * 规则：
 *  - 先整文件校验，任何一行不合格则整体回滚，并报告行号；
 *  - 以 sample_key 幂等，重复执行不会产生重复比赛；
 *  - 已被编辑过的演示记录（is_demo=1）不覆盖，避免课堂演示数据被冲掉。
 */
class SeedController extends Controller
{
    /** 固定表头，顺序必须完全一致 */
    private const HEADER = [
        'sample_key', 'tournament_edition', 'tournament_name',
        'home_team_code', 'home_team_name', 'away_team_code', 'away_team_name',
        'venue_name', 'venue_city', 'venue_timezone',
        'stage', 'group_name', 'kickoff_at', 'match_status', 'publication_status',
        'home_score', 'away_score', 'is_demo', 'source_url', 'source_checked_at',
    ];

    private const BRACKET_FIELDS = [
        'home_source', 'away_source', 'winner_side', 'decided_by', 'home_penalties', 'away_penalties',
    ];

    /**
     * 导入样本数据。
     *
     * @param string|null $file 自定义 CSV 路径（别名或绝对路径），默认 @app/data/seed/world-cup-sample.csv
     * @return int 退出码
     */
    public function actionFixtures($file = null)
    {
        $path = $file === null
            ? Yii::getAlias('@app/data/seed/world-cup-sample.csv')
            : Yii::getAlias($file);

        if (!is_file($path)) {
            $this->stderr("找不到样本文件：{$path}\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }

        try {
            $rows = $this->readRows($path);
            if ($file === null) {
                $rows = array_merge($rows, $this->readRows(Yii::getAlias('@app/data/seed/world-cup-2026.csv')));
            }
        } catch (\RuntimeException $e) {
            $this->stderr($e->getMessage() . "\n");
            return ExitCode::DATAERR;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $stats = $this->importRows($rows);
            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();
            $this->stderr('导入失败，已整体回滚：' . $e->getMessage() . "\n");
            return ExitCode::DATAERR;
        }

        $this->stdout(sprintf(
            "导入完成：比赛 新建 %d / 更新 %d / 保留演示 %d；国家队 %d，场馆 %d，届次 %d。\n",
            $stats['created'], $stats['updated'], $stats['preserved'],
            $stats['teams'], $stats['venues'], $stats['tournaments']
        ));

        if ($file === null) {
            return $this->actionEnrich();
        }

        return ExitCode::OK;
    }

    /**
     * 幂等导入 2026 届次元信息、48 支球队档案、16 座球场档案与精选集锦。
     */
    public function actionEnrich(): int
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $tournament = Tournament::findOne(['edition' => Tournament::DEFAULT_EDITION]);
            if ($tournament !== null) {
                $tournament->name = '2026 美加墨国际足联世界杯';
                $tournament->start_date = '2026-06-11';
                $tournament->end_date = '2026-07-19';
                $tournament->hosts = '加拿大 · 墨西哥 · 美国';
                $tournament->summary = '第 23 届国际足联世界杯首次由加拿大、墨西哥与美国三国联合主办，历史性扩军至 48 支球队、12 个小组，在 16 座北美地标球场激战 104 场，最终西班牙加时 1:0 力克阿根廷夺得队史第二座大力神杯。';
                $this->saveOrFail($tournament, 'tournament-2026');
            }

            $teamCount = $this->importTeamsMeta(Yii::getAlias('@app/data/seed/national-teams-2026.csv'));
            $venueCount = $this->importVenuesMeta(Yii::getAlias('@app/data/seed/venues-2026.csv'));
            $highlightCount = $this->importHighlights(Yii::getAlias('@app/data/seed/highlights-2026.csv'));

            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();
            $this->stderr('补充数据导入失败，已整体回滚：' . $e->getMessage() . "\n");
            return ExitCode::DATAERR;
        }

        $this->stdout(sprintf(
            "补充数据完成：更新国家队 %d 支、球场 %d 座、精选集锦 %d 条。\n",
            $teamCount, $venueCount, $highlightCount
        ));

        return ExitCode::OK;
    }

    private function readCsvAssoc(string $path): array
    {
        if (!is_file($path)) {
            throw new \RuntimeException("找不到补充数据文件：{$path}");
        }
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new \RuntimeException("无法打开补充数据文件：{$path}");
        }
        $header = fgetcsv($handle, 0, ',', '"', '\\');
        if ($header === false) {
            fclose($handle);
            return [];
        }
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $header = array_map('trim', $header);

        $rows = [];
        while (($cells = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
            if ($cells === [null] || (count($cells) === 1 && trim((string) $cells[0]) === '')) {
                continue;
            }
            $rows[] = array_combine($header, array_map('trim', $cells));
        }
        fclose($handle);
        return $rows;
    }

    private function importTeamsMeta(string $path): int
    {
        $updated = 0;
        foreach ($this->readCsvAssoc($path) as $row) {
            $team = NationalTeam::findOne(['code' => $row['code']]);
            if ($team === null) {
                continue;
            }
            $team->setAttributes([
                'name_zh' => $row['name_zh'],
                'confederation' => $row['confederation'],
                'flag_code' => $row['flag_code'],
                'is_host' => (int) $row['is_host'],
                'titles_count' => (int) $row['titles_count'],
                'is_debut' => (int) $row['is_debut'],
                'summary' => $row['summary'],
            ], false);
            $this->saveOrFail($team, 'team-' . $row['code']);
            $updated++;
        }
        return $updated;
    }

    private function importVenuesMeta(string $path): int
    {
        $updated = 0;
        foreach ($this->readCsvAssoc($path) as $row) {
            $venue = Venue::findOne(['name' => $row['name'], 'city' => $row['city']]);
            if ($venue === null) {
                continue;
            }
            $venue->setAttributes([
                'name_zh' => $row['name_zh'],
                'city_zh' => $row['city_zh'],
                'country' => $row['country'],
                'capacity' => $row['capacity'] === '' ? null : (int) $row['capacity'],
                'image_path' => $row['image_path'] === '' ? null : $row['image_path'],
                'image_credit' => $row['image_credit'] === '' ? null : $row['image_credit'],
                'summary' => $row['summary'],
            ], false);
            $this->saveOrFail($venue, 'venue-' . $row['name']);
            $updated++;
        }
        return $updated;
    }

    private function importHighlights(string $path): int
    {
        $count = 0;
        foreach ($this->readCsvAssoc($path) as $row) {
            $fixture = $row['fixture_sample_key'] !== ''
                ? Fixture::findOne(['sample_key' => $row['fixture_sample_key']])
                : null;
            $highlight = Highlight::findOne(['highlight_key' => $row['highlight_key']])
                ?? new Highlight(['highlight_key' => $row['highlight_key']]);

            $highlight->setAttributes([
                'fixture_id' => $fixture ? $fixture->id : null,
                'title' => $row['title'],
                'tag' => $row['tag'],
                'summary' => $row['summary'],
                'video_url' => $row['video_url'],
                'cover_image' => $row['cover_image'] === '' ? null : $row['cover_image'],
                'is_featured' => (int) $row['is_featured'],
                'sort_order' => (int) $row['sort_order'],
                'publication_status' => $row['publication_status'] ?: Highlight::STATUS_PUBLISHED,
            ], false);
            $this->saveOrFail($highlight, $row['highlight_key']);
            $count++;
        }
        return $count;
    }

    /**
     * 读取并逐行校验 CSV，返回已规范化的行数组。
     *
     * @throws \RuntimeException 文件结构或单元格内容不合法
     */
    private function readRows(string $path): array
    {
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new \RuntimeException("无法打开样本文件：{$path}");
        }

        $header = fgetcsv($handle, 0, ',', '"', '\\');
        if ($header === false) {
            fclose($handle);
            throw new \RuntimeException('样本文件是空的。');
        }
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $header = array_map('trim', $header);

        if ($header !== self::HEADER && $header !== array_merge(self::HEADER, self::BRACKET_FIELDS)) {
            fclose($handle);
            throw new \RuntimeException(
                "表头不匹配。\n期望：" . implode(',', self::HEADER) . "\n实际：" . implode(',', $header)
            );
        }

        $rows = [];
        $lineNo = 1;
        while (($cells = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
            $lineNo++;
            if ($cells === [null] || (count($cells) === 1 && trim((string) $cells[0]) === '')) {
                continue; // 跳过空行
            }
            if (count($cells) !== count($header)) {
                fclose($handle);
                throw new \RuntimeException("第 {$lineNo} 行列数错误：期望 " . count($header) . ' 列，实际 ' . count($cells) . ' 列。');
            }
            $row = array_combine($header, array_map('trim', $cells));
            $rows[] = $this->normalizeRow($row, $lineNo);
        }
        fclose($handle);

        if ($rows === []) {
            throw new \RuntimeException('样本文件里没有数据行。');
        }

        return $rows;
    }

    /**
     * 校验单行并把时间统一换算成 UTC、把数字转成整型。
     *
     * @throws \RuntimeException 单元格不合法
     */
    private function normalizeRow(array $row, int $lineNo): array
    {
        $fail = static function (string $message) use ($lineNo) {
            throw new \RuntimeException("第 {$lineNo} 行：{$message}");
        };

        foreach (['sample_key', 'tournament_edition', 'home_team_code', 'away_team_code', 'venue_name', 'venue_city', 'venue_timezone', 'kickoff_at', 'match_status', 'publication_status', 'is_demo'] as $field) {
            if ($row[$field] === '') {
                $fail("字段 {$field} 不能为空。");
            }
        }

        if (!preg_match('/^[A-Z0-9]{3}$/', $row['home_team_code']) || !preg_match('/^[A-Z0-9]{3}$/', $row['away_team_code'])) {
            $fail('球队代码必须是 3 位大写 ASCII 字母或数字。');
        }
        if ($row['home_team_code'] === $row['away_team_code']) {
            $fail('主队与客队不能相同。');
        }
        if (!in_array($row['match_status'], [Fixture::STATUS_SCHEDULED, Fixture::STATUS_FINISHED], true)) {
            $fail("match_status 只能是 scheduled 或 finished，实际为 {$row['match_status']}。");
        }
        if (!in_array($row['publication_status'], [Fixture::PUBLICATION_DRAFT, Fixture::PUBLICATION_PUBLISHED], true)) {
            $fail("publication_status 只能是 draft 或 published，实际为 {$row['publication_status']}。");
        }
        if (!in_array($row['is_demo'], ['0', '1'], true)) {
            $fail('is_demo 只能是 0 或 1。');
        }

        $kickoff = $this->toUtc($row['kickoff_at']);
        if ($kickoff === null) {
            $fail("kickoff_at 不是带时区的 ISO 8601 时间：{$row['kickoff_at']}。");
        }

        $finished = $row['match_status'] === Fixture::STATUS_FINISHED;
        $homeScore = $this->toScore($row['home_score']);
        $awayScore = $this->toScore($row['away_score']);

        if ($finished) {
            if ($homeScore === null || $awayScore === null) {
                $fail('已完赛的行必须同时填写 0-99 的双方比分（0 是合法比分）。');
            }
        } elseif ($row['home_score'] !== '' || $row['away_score'] !== '') {
            $fail('未开赛的行不能填写比分。');
        }

        $sourceCheckedAt = $row['source_checked_at'] === '' ? null : $this->toUtc($row['source_checked_at']);
        if ($row['source_checked_at'] !== '' && $sourceCheckedAt === null) {
            $fail("source_checked_at 不是合法时间：{$row['source_checked_at']}。");
        }
        if ($row['is_demo'] === '0' && ($row['source_url'] === '' || $sourceCheckedAt === null)) {
            $fail('正式样本（is_demo=0）必须填写 source_url 与 source_checked_at。');
        }
        if ($row['source_url'] !== '' && filter_var($row['source_url'], FILTER_VALIDATE_URL) === false) {
            $fail("source_url 不是合法 URL：{$row['source_url']}。");
        }

        return [
            'sample_key' => $row['sample_key'],
            'edition' => (int) $row['tournament_edition'],
            'tournament_name' => $row['tournament_name'] === '' ? 'FIFA World Cup' : $row['tournament_name'],
            'home_code' => $row['home_team_code'],
            'home_name' => $row['home_team_name'] === '' ? $row['home_team_code'] : $row['home_team_name'],
            'away_code' => $row['away_team_code'],
            'away_name' => $row['away_team_name'] === '' ? $row['away_team_code'] : $row['away_team_name'],
            'venue_name' => $row['venue_name'],
            'venue_city' => $row['venue_city'],
            'venue_timezone' => $row['venue_timezone'],
            'stage' => $row['stage'] === '' ? 'group' : $row['stage'],
            'group_name' => $row['group_name'] === '' ? null : $row['group_name'],
            'kickoff_at' => $kickoff,
            'match_status' => $row['match_status'],
            'publication_status' => $row['publication_status'],
            'home_score' => $homeScore,
            'away_score' => $awayScore,
            'is_demo' => (int) $row['is_demo'],
            'source_url' => $row['source_url'] === '' ? null : $row['source_url'],
            'source_checked_at' => $sourceCheckedAt,
            'bracket' => $this->normalizeBracket($row, $fail, $homeScore, $awayScore),
        ];
    }

    private function normalizeBracket(array $row, callable $fail, ?int $home, ?int $away): array
    {
        if (!array_key_exists('winner_side', $row)) {
            return [];
        }

        $fields = array_map(static fn (string $value) => $value === '' ? null : $value,
            array_intersect_key($row, array_flip(self::BRACKET_FIELDS)));
        foreach (['home_source', 'away_source'] as $source) {
            if ($fields[$source] !== null && !preg_match('/^(winner|loser):[A-Za-z0-9_-]{1,80}$/D', $fields[$source])) {
                $fail("{$source} 必须是 winner:比赛键 或 loser:比赛键。");
            }
        }
        if (count(array_filter($fields, static fn ($value) => $value !== null)) === 0) {
            return $fields;
        }

        $winner = $fields['winner_side'];
        $method = $fields['decided_by'];
        if (!isset(Fixture::KNOCKOUT_ROUNDS[$row['stage']])
            || ($winner !== null && (!in_array($winner, ['home', 'away'], true) || $home === null))
            || ($method !== null && (!in_array($method, ['regular', 'extra-time', 'penalties'], true) || $winner === null))) {
            $fail('淘汰赛轮次、胜方或决胜方式不合法。');
        }
        if ($method === 'penalties') {
            $homePenalties = $this->toScore($fields['home_penalties'] ?? '');
            $awayPenalties = $this->toScore($fields['away_penalties'] ?? '');
            if ($home !== $away || $homePenalties === null || $awayPenalties === null || $homePenalties === $awayPenalties
                || $winner !== ($homePenalties > $awayPenalties ? 'home' : 'away')) {
                $fail('点球决胜须有相同的比赛比分和与胜方一致的点球比分。');
            }
            $fields['home_penalties'] = $homePenalties;
            $fields['away_penalties'] = $awayPenalties;
        } elseif ($fields['home_penalties'] !== null || $fields['away_penalties'] !== null
            || ($winner !== null && ($home === $away || $winner !== ($home > $away ? 'home' : 'away')))) {
            $fail('比分与决胜方式或胜方不一致。');
        }
        return $fields;
    }

    /**
     * 数据库导入，调用方负责事务。
     */
    private function importRows(array $rows): array
    {
        $stats = ['created' => 0, 'updated' => 0, 'preserved' => 0, 'teams' => 0, 'venues' => 0, 'tournaments' => 0];
        $now = gmdate('Y-m-d H:i:s');

        foreach ($rows as $row) {
            $tournament = Tournament::findOne(['edition' => $row['edition']]);
            if ($tournament === null) {
                $tournament = new Tournament([
                    'edition' => $row['edition'],
                    'name' => $row['tournament_name'],
                    'summary' => $row['tournament_name'] . ' 精选小组赛，仅收录课程演示所需的场次。',
                ]);
                $this->saveOrFail($tournament, $row['sample_key']);
                $stats['tournaments']++;
            }

            $homeTeam = $this->ensureTeam($row['home_code'], $row['home_name'], $stats);
            $awayTeam = $this->ensureTeam($row['away_code'], $row['away_name'], $stats);

            $venue = Venue::findOne(['name' => $row['venue_name'], 'city' => $row['venue_city']]);
            if ($venue === null) {
                $venue = new Venue([
                    'name' => $row['venue_name'],
                    'city' => $row['venue_city'],
                    'timezone' => $row['venue_timezone'],
                ]);
                $this->saveOrFail($venue, $row['sample_key']);
                $stats['venues']++;
            }

            $fixture = Fixture::findOne(['sample_key' => $row['sample_key']]);
            if ($fixture !== null && $fixture->isDemo()) {
                $stats['preserved']++;
                continue;
            }
            $isNew = $fixture === null;
            if ($isNew) {
                $fixture = new Fixture(['sample_key' => $row['sample_key']]);
            }

            $finished = $row['match_status'] === Fixture::STATUS_FINISHED;
            // 比分更新时间取开球后 2 小时，保证重复导入结果稳定（真实录入由 W11 覆盖）。
            $scoreUpdatedAt = $finished
                ? (new \DateTimeImmutable($row['kickoff_at'], new \DateTimeZone('UTC')))->modify('+2 hours')->format('Y-m-d H:i:s')
                : null;

            $fixture->setAttributes([
                'tournament_id' => $tournament->id,
                'venue_id' => $venue->id,
                'home_team_id' => $homeTeam->id,
                'away_team_id' => $awayTeam->id,
                'stage' => $row['stage'],
                'group_name' => $row['group_name'],
                'kickoff_at' => $row['kickoff_at'],
                'match_status' => $row['match_status'],
                'publication_status' => $row['publication_status'],
                'home_score' => $row['home_score'],
                'away_score' => $row['away_score'],
                'is_demo' => $row['is_demo'],
                'source_url' => $row['source_url'],
                'source_checked_at' => $row['source_checked_at'],
                'published_at' => $fixture->published_at ?: ($row['publication_status'] === Fixture::PUBLICATION_PUBLISHED
                    ? ($row['source_checked_at'] ?? $now)
                    : null),
                'score_updated_at' => $scoreUpdatedAt,
            ] + $row['bracket'], false);

            $this->saveOrFail($fixture, $row['sample_key']);
            $stats[$isNew ? 'created' : 'updated']++;
        }

        return $stats;
    }

    /**
     * 按代码取国家队，名称变化时更新。
     */
    private function ensureTeam(string $code, string $name, array &$stats): NationalTeam
    {
        $team = NationalTeam::findOne(['code' => $code]);
        if ($team === null) {
            $team = new NationalTeam(['code' => $code, 'name' => $name]);
            $this->saveOrFail($team, $code);
            $stats['teams']++;
            return $team;
        }
        if ($team->name !== $name) {
            $team->name = $name;
            $this->saveOrFail($team, $code);
        }

        return $team;
    }

    /**
     * 保存失败时抛出带字段错误的异常，由上层回滚事务。
     */
    private function saveOrFail(\yii\db\ActiveRecord $model, string $label): void
    {
        if ($model->save()) {
            return;
        }
        $messages = [];
        foreach ($model->getErrors() as $attribute => $errors) {
            $messages[] = $attribute . ': ' . implode('；', $errors);
        }
        throw new \RuntimeException("[{$label}] " . implode(' | ', $messages));
    }

    /**
     * 带偏移量的 ISO 8601 → UTC "Y-m-d H:i:s"；无法解析返回 null。
     */
    private function toUtc(string $value): ?string
    {
        try {
            $date = new \DateTimeImmutable($value, new \DateTimeZone('UTC'));
        } catch (\Exception $e) {
            return null;
        }

        return $date->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d H:i:s');
    }

    /**
     * 比分单元格：空串返回 null，0 必须保留为 0。
     */
    private function toScore(string $value): ?int
    {
        if ($value === '') {
            return null;
        }
        if (!preg_match('/^\d{1,2}$/', $value)) {
            return null;
        }

        return (int) $value;
    }
}
